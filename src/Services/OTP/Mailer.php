<?php

namespace Services\OTP;

use App\Mail\OTPMailer;
use Domain\OTPs\Models\Otp;
use Illuminate\Support\Facades\Mail;

class Mailer{

    public function sendOtpMail($user){
        $otp = new Otp([
            'otp'       => rand(11111, 99999),
            'type'      => 'email',
            'status'    => false,
            'login'     => $user->email
        ]);
        Mail::to($user->email)->queue(new OTPMailer($otp->otp));
        $otp->save();
        $user->last_otp_id = $otp->id;
        $user->save();
        return true;
    }

}
