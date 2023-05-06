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

    public $phone;
    public $message;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($phone, $message)
    {
        $this->phone   = $phone;
        $this->message = $message;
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
