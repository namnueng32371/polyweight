<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WeightUpdated implements ShouldBroadcast
{
    public $value;

    public function __construct($value)
    {
        $this->value = $value;
    }

    public function broadcastOn()
    {
        return new Channel('weights');
    }
}
