<?php

namespace Services\FCM;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;


class FcmNotification
{
    /**
     * Send notification for given user's device_token with notification_body and data.
     */
    public function send($device_token, $notification_body, $data){
        if($device_token){
            $messaging = app('firebase.messaging');

            $message = CloudMessage::withTarget('token', $device_token)
                ->withNotification($notification_body)
                ->withData($data); // optional

            $messaging->send($message);
        }
    }
}
