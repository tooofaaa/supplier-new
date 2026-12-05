<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcast when warehouse zone capacity changes.
 *
 * Channels:
 *   - customer:warehouse:zones -> notifies customers of zone availability
 *   - supplier:warehouse:zones -> notifies suppliers of zone availability
 */
class WarehouseCapacityChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $zone;
    public int $capacity;
    public int $available;
    public string $changedAt;

    /**
     * Create a new event instance.
     */
    public function __construct(string $zone, int $capacity, int $available, string $changedAt = null)
    {
        $this->zone = $zone;
        $this->capacity = $capacity;
        $this->available = $available;
        $this->changedAt = $changedAt ?? now()->toIso8601String();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('customer:warehouse:zones'),
            new Channel('supplier:warehouse:zones'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'zone' => $this->zone,
            'capacity' => $this->capacity,
            'available' => $this->available,
            'changed_at' => $this->changedAt,
            'event' => 'warehouse.capacity.changed',
        ];
    }
}