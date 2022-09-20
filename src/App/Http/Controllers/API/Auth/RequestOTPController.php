<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\LoginRequest;
use App\Http\Requests\OTPRequest;
use App\Mail\OTPMailer;
use App\Models\Otp;
use Domain\Users\Models\User;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Mail;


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
     *         @OA\Examples(example="en", value="en", summary="English"),
     *         @OA\Examples(example="tk", value="tk", summary="Turkmen"),
     *    ),
     * )
    */

    //TODO: Put throttling in requesting otp
    public function getOTP(OTPRequest $request){
        $user = User::where('email', $request->login)->first();
        if($user){
            $otp = new Otp([
                'otp'       => rand(11111, 99999),
                'type'      => 'email',
                'status'    => false
            ]);
            $otp->save();
            $user->last_otp_id = $otp->id;
            $user->save();
            Mail::to($request->login)->queue(new OTPMailer($otp->otp));
            return response()->json([
                'success'   => true,
                'data'      => [
                    'message' => 'OK'
                ]
            ], 200);
        }
        else{
            $user = User::where('phone', $request->login)->first();
            $otp = new Otp([
                'otp'       => rand(11111, 99999),
                'type'      => 'phone',
                'status'    => false
            ]);
            $otp->save();
            $user->last_otp_id = $otp->id;
            $user->save();

            $client = new Client();
            $res = $client->request('POST', 'https://minjust.gov.tm/api/notariat_sms', [
                'headers' => [
                  'Accept' => 'application/json',
                  'content-type' => 'application/json'
                ],
                'json' => [
                    'message' => Lang::get('auth.sms_verification_text') . $otp->otp,
                    'phone'   => '6' . $request->login
                ]
              ]);

            $data = $res->getBody();

            return json_decode($data);
        }
        return response()->json([
            'message' => Lang::get('auth.email_or_phone_not_found')
        ], 404);

    }
}
