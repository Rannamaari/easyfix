<?php

namespace App\Http\Controllers\Api;

use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobRequest;
use App\Http\Resources\JobRequestResource;
use App\Models\JobRequest;
use App\Services\JobRequestCreator;
use App\Services\SmsNotifier;
use App\Services\TelegramNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * A customer's own work requests, for the mobile app.
 */
class RequestController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $jobs = $request->user()
            ->jobRequestsAsCustomer()
            ->with(['category', 'service', 'provider', 'latestQuote', 'updateRequests'])
            ->latest()
            ->paginate(20);

        return JobRequestResource::collection($jobs);
    }

    /**
     * Send a new request. It takes the same fields as the website form and is saved by the same code.
     */
    public function store(StoreJobRequest $request, JobRequestCreator $creator): JsonResponse
    {
        $job = $creator->create($request->user(), $request);

        return (new JobRequestResource($this->detail($job)))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, JobRequest $jobRequest): JobRequestResource
    {
        $this->ownedBy($request, $jobRequest);
        $jobRequest->markCustomerSeen();

        return new JobRequestResource($this->detail($jobRequest));
    }

    /**
     * "Ask for an update": the team is told on Telegram, exactly as on the website.
     */
    public function requestUpdate(Request $request, JobRequest $jobRequest, TelegramNotifier $telegramNotifier): JsonResponse
    {
        $this->ownedBy($request, $jobRequest);

        if ($jobRequest->updateRequests()->where('status', 'open')->exists()) {
            return response()->json([
                'message' => 'You already asked for an update. Please wait for our reply.',
            ], 409);
        }

        $data = $request->validate([
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $updateRequest = $jobRequest->updateRequests()->create([
            'requested_by_user_id' => $request->user()->id,
            'requested_by_role' => $request->user()->role ?? 'customer',
            'message' => $data['message'] ?? null,
            'status' => 'open',
        ]);

        $telegramNotifier->sendCustomerUpdateRequest($jobRequest, $updateRequest);

        return response()->json([
            'message' => 'Update asked. We will reply soon.',
        ], 201);
    }

    /**
     * Accept the quote. Same steps as the website: the job moves to "approved",
     * the team is told on Telegram and the customer gets the payment details by SMS.
     */
    public function approveQuote(Request $request, JobRequest $jobRequest): JsonResponse
    {
        $this->ownedBy($request, $jobRequest);

        $quote = $jobRequest->latestQuote;

        if (! $quote || $quote->status !== 'sent') {
            return response()->json(['message' => 'There is no quote waiting for your answer.'], 409);
        }

        $quote->approve();
        $jobRequest->updateStatus(JobStatus::Approved, 'Quote approved by customer', $request->user()->id);
        app(TelegramNotifier::class)->sendQuoteApproved($jobRequest->fresh(['customer', 'latestQuote', 'category', 'service']));
        app(SmsNotifier::class)->sendQuoteApprovedPaymentDetails($jobRequest->fresh(['customer']), $quote->fresh());

        return (new JobRequestResource($this->detail($jobRequest->fresh())))->response();
    }

    /**
     * Decline the quote. As on the website, this closes the request.
     */
    public function rejectQuote(Request $request, JobRequest $jobRequest): JsonResponse
    {
        $this->ownedBy($request, $jobRequest);

        $quote = $jobRequest->latestQuote;

        if (! $quote || $quote->status !== 'sent') {
            return response()->json(['message' => 'There is no quote waiting for your answer.'], 409);
        }

        $quote->reject();
        $jobRequest->updateStatus(JobStatus::Cancelled, 'Quote rejected by customer', $request->user()->id);

        return (new JobRequestResource($this->detail($jobRequest->fresh())))->response();
    }

    private function ownedBy(Request $request, JobRequest $jobRequest): void
    {
        // 404, not 403: nobody learns whether another customer's request number exists.
        abort_unless($jobRequest->customer_id === $request->user()->id, 404, 'Request not found.');
    }

    private function detail(JobRequest $job): JobRequest
    {
        return $job->load([
            'category',
            'service',
            'provider',
            'latestQuote.items',
            'statusUpdates',
            'updateRequests',
        ]);
    }
}
