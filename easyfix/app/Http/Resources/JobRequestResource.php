<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * One work request as the mobile app sees it. Only things the customer already sees on the
 * website are included: no admin notes, no internal fields.
 *
 * @mixin \App\Models\JobRequest
 */
class JobRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $status = $this->status;
        $quote = $this->relationLoaded('latestQuote') ? $this->latestQuote : null;
        $showQuote = $quote && in_array($quote->status, ['sent', 'approved', 'rejected'], true);

        return [
            'id' => $this->id,
            'status' => $status->value,
            'status_label' => $status->label(),
            // 1 Received, 2 Confirmed, 3 Technician, 4 Done. 0 means cancelled.
            'stage' => $status->customerStage(),
            'stage_message' => $status->customerMessage(),
            'is_open' => $status->isOpen(),
            'category' => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'icon' => $this->category->illustrationName(),
            ] : null,
            'service' => $this->service?->name,
            'description' => $this->description,
            'address' => $this->address,
            'urgent' => (bool) $this->urgent_requested,
            'preferred_time' => $this->preferred_time?->toIso8601String(),
            'scheduled_time' => $this->scheduled_time?->toIso8601String(),
            'technician' => $this->provider?->name,
            'has_open_update_request' => $this->relationLoaded('updateRequests')
                ? $this->updateRequests->contains('status', 'open')
                : null,
            'quote' => $showQuote ? [
                'id' => $quote->id,
                'status' => $quote->status,
                'total' => $quote->total ?? $quote->amount,
                'notes' => $quote->notes,
                'can_respond' => $quote->status === 'sent',
                'items' => $quote->relationLoaded('items')
                    ? $quote->items->map(fn ($item) => [
                        'description' => $item->description,
                        'amount' => $item->amount,
                    ])->values()
                    : null,
            ] : null,
            'history' => $this->whenLoaded('statusUpdates', fn () => $this->statusUpdates->map(fn ($update) => [
                'status' => $update->status,
                'note' => $update->note,
                'at' => $update->created_at?->toIso8601String(),
            ])->values()),
            'update_requests' => $this->whenLoaded('updateRequests', fn () => $this->updateRequests->map(fn ($update) => [
                'id' => $update->id,
                'message' => $update->message,
                'status' => $update->status,
                'response' => $update->response,
                'responded_at' => $update->responded_at?->toIso8601String(),
                'created_at' => $update->created_at?->toIso8601String(),
            ])->values()),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
