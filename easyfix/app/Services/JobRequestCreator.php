<?php

namespace App\Services;

use App\Enums\JobStatus;
use App\Jobs\ProcessRequestPhotoJob;
use App\Mail\JobConfirmation;
use App\Models\BookingSetting;
use App\Models\JobRequest;
use App\Models\RequestPhoto;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Creates a customer's work request. The website form and the mobile app API both use this,
 * so a request made from either place is saved and announced in exactly the same way.
 */
class JobRequestCreator
{
    public function __construct(private TelegramNotifier $telegramNotifier)
    {
    }

    /**
     * @param  Request  $request  already validated with StoreJobRequest's rules
     */
    public function create(User $user, Request $request): JobRequest
    {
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
            $preferredTime = Carbon::parse($request->preferred_date . ' ' . $request->preferred_time_slot);
        } elseif ($request->filled('preferred_time')) {
            $preferredTime = Carbon::parse($request->preferred_time);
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

        // Photos are stored temporarily, then processed in the background.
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

        $job->statusUpdates()->create([
            'status' => JobStatus::Requested->value,
            'note' => 'Job request submitted',
            'user_id' => $user->id,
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

        $this->telegramNotifier->sendNewJobRequest($job);
        app(SmsNotifier::class)->sendRequestReceived($job->fresh(['customer']));

        return $job;
    }
}
