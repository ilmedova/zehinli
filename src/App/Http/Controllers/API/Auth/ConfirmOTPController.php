<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\OTPConfirmRequest;
use App\Http\Resources\API\Auth\UserResource;
use App\Http\Resources\ErrorResource;
use Domain\OTPs\Models\Otp;
use Domain\Users\Models\User;
use Illuminate\Support\Facades\Lang;


 /**
 *  @OA\Info(
 *     version="1.0",
 *     title="Zehinli Portal API"
 * )
 *  @OA\PathItem(path="/api")
 *  @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     in="header",
 *     name="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *   )
 */


class ConfirmOTPController extends Controller
{

    /**
     * @OA\Post(
     *     path="/api/auth/confirm-otp",
     *     summary="Confirm received otp",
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
     *                 @OA\Property(
     *                     property="otp",
     *                     type="string"
     *                 ),
     *                 example={"login": "2553499", "otp": 34567}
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
     *     @OA\Parameter(
     *         description="Device",
     *         in="header",
     *         name="X-device",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="android", value="android", summary="Android"),
     *         @OA\Examples(example="ios", value="ios", summary="iOS"),
     *         @OA\Examples(example="web", value="web", summary="Web"),
     *    ),
     *    @OA\Parameter(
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

    public function confirmOTP(OTPConfirmRequest $request){
        $user = User::where('email', $request->login)->orWhere('phone', $request->login)->first();
        if($user){
            $otp = Otp::find($user->last_otp_id);
            if($request->otp == $otp->otp){
                if($otp->status){
                    return ErrorResource::make(['error_code' => 401, 'message' => Lang::get('auth.code_already_used')]);
                }
                $otp->status = true;
                $user->tokens()->delete();
                $user->device = $request->header('X-device');
                $user->fcm_token = $request->header('X-fcm-token');
                $user->save();
                $user->token = $user->createToken('auth_token')->plainTextToken;
                return UserResource::make($user);
            }
            else{
                return ErrorResource::make(['error_code' => 401, 'message' => Lang::get('auth.otp_does_not_match')]);
            }
        }
        return ErrorResource::make(['error_code' => 404, 'message' => Lang::get('auth.email_or_phone_not_found')]);
    }


}
