<?php

namespace Services\OTP;

use Domain\OTPs\Models\Otp;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Lang;

class SMS{

    public function sendOtpSMS($user){

        $otp = new Otp([
            'otp'       => rand(11111, 99999),
            'type'      => 'phone',
            'status'    => false,
            'login'     => $user->phone
        ]);

        $client = new Client();
        $response = $client->request('POST', 'https://minjust.gov.tm/api/notariat_sms', [
            'headers' => [
                'Accept' => 'application/json',
                'content-type' => 'application/json'
            ],
            'json' => [
                'message' => Lang::get('auth.sms_verification_text') . $otp->otp,
                'phone'   => '6' . $user->phone
            ]
        ]);

        $data = json_decode($response->getBody());

        if($data->message == 'success'){
            $otp->save();
            $user->last_otp_id = $otp->id;
            $user->save();
            return true;
        }

        return false;
    }

}
