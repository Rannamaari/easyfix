<?php

namespace App\Http\Controllers;

use App\Enums\JobStatus;
use App\Http\Requests\StoreJobRequest;
use App\Models\BookingSetting;
use App\Models\JobRequest;
use App\Models\RequestPhoto;
use App\Jobs\ProcessRequestPhotoJob;
use App\Models\ServiceCategory;
use App\Services\SmsNotifier;
use App\Services\TelegramNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\JobConfirmation;
use Illuminate\Support\Str;

class CustomerJobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = $request->user()
            ->jobRequestsAsCustomer()
            ->with(['category', 'service', 'provider', 'latestQuote'])
            ->latest()
            ->paginate(10);

        return view('jobs.index', compact('jobs'));
    }

    public function create(Request $request)
    {
        $bookingSettings = BookingSetting::current();
        $categories = ServiceCategory::with('services')
            ->active()
            ->ordered()
            ->get();

        $addresses = auth()->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        // Links such as /jobs/request?category=plumbing open the form with that service already chosen.
        $wanted = Str::lower((string) $request->query('category', ''));
        $preselectedCategoryId = $wanted === '' ? null : $categories->first(
            fn (ServiceCategory $category) => (string) $category->id === $wanted
                || $category->slug === $wanted
                || $category->illustrationName() === $wanted
        )?->id;

        return view('jobs.create', compact('categories', 'addresses', 'bookingSettings', 'preselectedCategoryId'));
    }

    public function store(StoreJobRequest $request, TelegramNotifier $telegramNotifier)
    {
        $user = $request->user();
        $bookingSettings = BookingSetting::current();
        $isUrgent = $request->boolean('urgent_service');

        if ($request->address_mode === 'saved') {
            $selectedAddress = $user->addresses()->whereKey($request->address_id)->firstOrFail();
        } else {
            $selectedAddress = $user->addresses()->create([
                'label' => $request->new_address_label,
                'custom_label' => $request->new_address_label === 'other' ? $request->new_address_custom_label : null,
                'address' => $request->new_address,
                'is_default' => $user->addresses()->count() === 0,
            ]);
        }

        $preferredTime = null;
        if ($request->filled('preferred_date') && $request->filled('preferred_time_slot')) {
            $preferredTime = \Carbon\Carbon::parse($request->preferred_date . ' ' . $request->preferred_time_slot);
        } elseif ($request->filled('preferred_time')) {
            $preferredTime = \Carbon\Carbon::parse($request->preferred_time);
        }

        $description = $request->description;
        if ($request->filled('specific_issue')) {
            $description .= "\n\nSpecific issue: " . $request->specific_issue;
        }

        $job = JobRequest::create([
            'customer_id' => $user->id,
            'service_category_id' => $request->service_category_id,
            'service_id' => $request->service_id,
            'requires_site_visit' => false,
            'visit_charge_amount' => null,
            'urgent_requested' => $isUrgent,
            'urgent_surcharge_amount' => $isUrgent ? $bookingSettings->urgent_surcharge_amount : 0,
            'customer_last_seen_at' => now(),
            'latest_customer_update_at' => now(),
            'description' => $description,
            'address' => $selectedAddress->address,
            'preferred_time' => $preferredTime,
            'status' => JobStatus::Requested,
        ]);

        // Handle photos (store temp, then queue processing)
        if ($request->hasFile('photos')) {
            $captions = $request->input('captions', []);
            foreach ($request->file('photos') as $index => $file) {
                $tempPath = $file->storeAs(
                    'tmp/requests/' . $job->id,
                    Str::uuid() . '-' . $file->getClientOriginalName(),
                    'local'
                );

                $photo = RequestPhoto::create([
                    'job_request_id' => $job->id,
                    'original_name' => $file->getClientOriginalName(),
                    'disk' => config('filesystems.disks.spaces.key') ? 'spaces' : 'public',
                    'caption' => $captions[$index] ?? null,
                    'status' => 'processing',
                ]);

                ProcessRequestPhotoJob::dispatch($photo->id, $tempPath, $file->getClientOriginalName());
            }
        }

        // Log initial status
        $job->statusUpdates()->create([
            'status' => JobStatus::Requested->value,
            'note' => 'Job request submitted',
            'user_id' => $request->user()->id,
        ]);

        if ($user->email) {
            try {
                Mail::to($user->email)->send(new JobConfirmation($job));
            } catch (\Throwable $exception) {
                Log::warning('Job confirmation email failed after request submission: ' . $exception->getMessage(), [
                    'job_request_id' => $job->id,
                    'customer_id' => $user->id,
                ]);
            }
        }
        $telegramNotifier->sendNewJobRequest($job);
        app(SmsNotifier::class)->sendRequestReceived($job->fresh(['customer']));

        $message = 'Your job request has been submitted. Our team will contact you shortly to confirm the next step.';
        if ($request->hasFile('photos')) {
            $message .= ' Photos uploaded, processing...';
        }

        return redirect()->route('jobs.show', $job)
            ->with('success', $message);
    }

    public function show(JobRequest $jobRequest)
    {
        // Ensure user owns this job
        if ($jobRequest->customer_id !== auth()->id()) {
            abort(403);
        }

        $jobRequest->load([
            'category',
            'service',
            'provider',
            'latestQuote.items',
            'approvedQuote.items',
            'quotes' => fn($q) => $q->latest(),
            'attachments',
            'statusUpdates.user',
            'messages.user',
            'updateRequests.requestedBy',
            'updateRequests.respondedBy',
            'payment',
            'photos',
        ]);

        $jobRequest->messageReads()->updateOrCreate(
            ['user_id' => auth()->id()],
            ['last_read_at' => now()]
        );
        $jobRequest->markCustomerSeen();

        return view('jobs.show', ['job' => $jobRequest]);
    }

    public function approveQuote(JobRequest $jobRequest)
    {
        if ($jobRequest->customer_id !== auth()->id()) {
            abort(403);
        }

        $quote = $jobRequest->latestQuote;

        if (!$quote || $quote->status !== 'sent') {
            return back()->with('error', 'No pending quote to approve.');
        }

        $quote->approve();
        $jobRequest->updateStatus(JobStatus::Approved, 'Quote approved by customer', auth()->id());
        app(TelegramNotifier::class)->sendQuoteApproved($jobRequest->fresh(['customer', 'latestQuote', 'category', 'service']));
        app(SmsNotifier::class)->sendQuoteApprovedPaymentDetails(
            $jobRequest->fresh(['customer']),
            $quote->fresh()
        );

        return back()->with('success', 'Quote approved! We\'ll assign a provider shortly.');
    }

    public function rejectQuote(JobRequest $jobRequest)
    {
        if ($jobRequest->customer_id !== auth()->id()) {
            abort(403);
        }

        $quote = $jobRequest->latestQuote;

        if (!$quote || $quote->status !== 'sent') {
            return back()->with('error', 'No pending quote to reject.');
        }

        $quote->reject();
        $jobRequest->updateStatus(JobStatus::Cancelled, 'Quote rejected by customer', auth()->id());

        return back()->with('success', 'Quote rejected and this request has been closed. Call or WhatsApp us if you would like a revised quote.');
    }
}
