<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\OTPRequest;
use App\Http\Resources\API\Auth\RequestOTPResource;
use App\Http\Resources\ErrorResource;
use Illuminate\Support\Facades\RateLimiter;
use Domain\Users\Models\User;
use Illuminate\Support\Facades\Lang;
use Services\OTP\Mailer;
use Services\OTP\SMS;

class RequestOTPController extends Controller
{

    /**
     * @OA\Post(
     *     path="/api/auth/request-otp",
     *     summary="Request new otp",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="login",
     *                     oneOf={
     *                          @OA\Schema(type="email", description="email"),
     *                          @OA\Schema(type="string", description="phone"),
     *                     }
     *                 ),
     *                 example={"login": "2553499"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     *      @OA\Parameter(
     *         description="Localization",
     *         in="header",
     *         name="X-Localization",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="ru", value="ru", summary="Russian"),
     *         @OA\Examples(example="tk", value="tk", summary="Turkmen"),
     *    ),
     *    @OA\Parameter(
     *         description="Device",
     *         in="header",
     *         name="X-device",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="android", value="android", summary="Android"),
     *         @OA\Examples(example="ios", value="ios", summary="iOS"),
     *         @OA\Examples(example="web", value="web", summary="Web"),
     *    ),
     *      @OA\Parameter(
     *         description="Version",
     *         in="header",
     *         name="X-Version",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="android", value="android", summary="Android"),
     *         @OA\Examples(example="ios", value="ios", summary="iOS"),
     *         @OA\Examples(example="web", value="web", summary="Web"),
     *    ),
     * )
    */

    public function getOTP(OTPRequest $request){
        // if (RateLimiter::tooManyAttempts('send-otp:'.$request->login, $perDay = 3)) {
        //     return ErrorResource::make(['error_code' => 500, 'message' => Lang::get('auth.too_many_attempts')]);
        // }
        // RateLimiter::hit('send-otp:'.$request->login, 60*60*24);
        $user = User::where('email', $request->login)->first();
        if($user){
            $mailer = new Mailer;
            $response = $mailer->sendOtpMail($user);
            if($response){
                return RequestOTPResource::make(['status'=>true,'message'=>'auth.sms_code_sent']);
            }
            return ErrorResource::make(['error_code' => 500, 'message' => Lang::get('auth.email_sent_failed')]);
        }
        else{
            $user = User::where('phone', $request->login)->first();
            if($user){
                $sms_service = new SMS();
                $response = $sms_service->sendOtpSMS($user);
                if($response){
                    return RequestOTPResource::make(['status' => true, 'message' => 'auth.sms_code_sent']);
                }
                return ErrorResource::make(['error_code' => 500, 'message' => Lang::get('auth.sms_sent_failed')]);
            }
        }

        return ErrorResource::make(['error_code' => 404, 'message' => Lang::get('auth.email_or_phone_not_found')]);
    }
}
