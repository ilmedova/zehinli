<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Mail\OTP;
use Domain\Users\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Mail;


class RequestOTPController extends Controller
{
    public function getOTP(LoginRequest $request){
        $user = User::where('email', $request->login)->first();
        if($user){
            $otp = new Otp([
                'otp'       => rand(11111, 99999),
                'type'      => $request->type,
                'status'    => false
            ]);
            Mail::to($request->login)->queue(new OTP($otp->otp));
            return response()->json([
                'success'   => true,
                'data'      => [
                    'message' => 'OK'
                ]
            ], 200);
        }
        else{
            $user = User::where('phone', $request->login)->first();
            //send SMS here
        }
        return response()->json([
            'message' => Lang::get('auth.email_or_phone_not_found')
        ], 404);

    }
}
