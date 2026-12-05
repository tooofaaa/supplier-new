<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcast when a supplier's verification is approved.
 *
 * Channel:
 *   - supplier:verification:{supplierId} -> notifies the supplier of approval
 */
class VerificationApproved implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $supplierId;
    public string $status;
    public string $documentType;

    /**
     * Create a new event instance.
     */
    public function __construct(int $supplierId, string $status = 'approved', string $documentType = 'verification')
    {
        $this->supplierId = $supplierId;
        $this->status = $status;
        $this->documentType = $documentType;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("supplier:verification:{$this->supplierId}"),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'supplier_id' => $this->supplierId,
            'status' => $this->status,
            'document_type' => $this->documentType,
            'event' => 'supplier.verification.approved',
        ];
    }
}