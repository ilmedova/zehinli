<?php

namespace Services\FCM;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;


class FcmNotification
{
    public function send($device_token, $notification_body){
        $messaging = app('firebase.messaging');


        $message = CloudMessage::withTarget($device_token, $device_token)
            ->withNotification($notification_body);
            //->withData($data); // optional

        $messaging->send($message);
    }
}
