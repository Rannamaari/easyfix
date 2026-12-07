<?php

namespace App\Http\Controllers;

use App\Enums\JobStatus;
use App\Http\Requests\StoreGuestJobRequest;
use App\Models\JobRequest;
use App\Services\SmsNotifier;

class GuestJobController extends Controller
{
    public function create()
    {
        return view('guest.create');
    }

    public function store(StoreGuestJobRequest $request)
    {
        return redirect()
            ->route('register')
            ->with('status', 'Please register or log in before requesting a service.');
    }

    public function show(string $token)
    {
        $job = JobRequest::where('guest_token', $token)
            ->with([
                'category',
                'service',
                'provider',
                'quotes' => fn($q) => $q->latest(),
            'attachments',
            'statusUpdates.user',
            'payment',
            'photos',
        ])
            ->firstOrFail();

        return view('guest.show', compact('job', 'token'));
    }

    public function approveQuote(string $token)
    {
        $job = JobRequest::where('guest_token', $token)->firstOrFail();
        $quote = $job->latestQuote;

        if (!$quote || $quote->status !== 'sent') {
            return back()->with('error', 'No pending quote to approve.');
        }

        $quote->approve();
        $job->updateStatus(JobStatus::Approved, 'Quote approved by guest');
        app(SmsNotifier::class)->sendQuoteApprovedPaymentDetails($job->fresh(), $quote->fresh());

        return back()->with('success', 'Quote approved! We\'ll assign a provider shortly.');
    }

    public function rejectQuote(string $token)
    {
        $job = JobRequest::where('guest_token', $token)->firstOrFail();
        $quote = $job->latestQuote;

        if (!$quote || $quote->status !== 'sent') {
            return back()->with('error', 'No pending quote to reject.');
        }

        $quote->reject();
        $job->updateStatus(JobStatus::Cancelled, 'Quote rejected by guest');

        return back()->with('success', 'Quote rejected and this request has been closed. Call or WhatsApp us if you would like a revised quote.');
    }
}
