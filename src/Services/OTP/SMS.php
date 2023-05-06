<?php

namespace Services\OTP;

use Domain\OTPs\Models\Otp;
use Illuminate\Support\Facades\Lang;
use Services\OTP\Events\SMSEvent;

class SMS{

    public function sendOtpSMS($user){

        $otp = new Otp([
            'otp'       => rand(11111, 99999),
            'type'      => 'phone',
            'status'    => false,
            'login'     => $user->phone
        ]);

        $event_data = [
            'message' => Lang::get('auth.sms_verification_text') . $otp->otp,
            'phone'   => '9936' . $user->phone
        ];

        event(new SMSEvent($event_data['phone'], $event_data['message']));

        $otp->save();
        $user->last_otp_id = $otp->id;
        $user->save();
        return true;

        return false;
    }

}
