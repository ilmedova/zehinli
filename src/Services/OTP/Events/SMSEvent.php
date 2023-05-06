<?php

namespace Services\OTP\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SMSEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $data = [];
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($event_data)
    {
        $this->data = $event_data;
    }

    public function broadcastOn()
    {
        return 'verifications';
    }

    public function broadcastAs()
    {
        return 'verifications';
    }
}
