<?php

namespace Services\OTP\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SMSEvent implements ShouldBroadcast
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
        return new Channel('verifications');
    }

    public function broadcastAs()
    {
        return 'sms_event';
    }

    public function broadcastWith()
    {
        return [
            'phone' => $this->phone,
            'message' => $this->message
        ];
    }
}
