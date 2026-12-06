<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VerificationApproved implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $supplierId;
    public $status;
    public $documentType;

    public function __construct($supplierId, $status, $documentType)
    {
        $this->supplierId = $supplierId;
        $this->status = $status;
        $this->documentType = $documentType;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('supplier:verification:' . $this->supplierId);
    }

    public function broadcastWith()
    {
        return [
            'supplierId' => $this->supplierId,
            'status' => $this->status,
            'documentType' => $this->documentType,
        ];
    }
}
