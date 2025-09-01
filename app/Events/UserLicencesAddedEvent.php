<?php

namespace App\Events;

use App\Models\OrderItem;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class UserLicencesAddedEvent implements OrderItemEventInterface
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    protected Collection $licences;
    protected OrderItem $orderItem;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Collection $licences, OrderItem $orderItem)
    {
        $this->licences = $licences;
        $this->orderItem = $orderItem;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn(): Channel|PrivateChannel|array
    {
        return new PrivateChannel('channel-name');
    }

    /**
     * @return Collection
     */
    public function getLicences(): Collection
    {
        return $this->licences;
    }

    /**
     * @return OrderItem
     */
    public function getOrderItem(): OrderItem
    {
        return $this->orderItem;
    }
}
