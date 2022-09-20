<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\LoginRequest;
use App\Http\Requests\OTPConfirmRequest;
use App\Http\Resources\UserResource;
use App\Models\Otp;
use Domain\Users\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
     *         @OA\Examples(example="en", value="en", summary="English"),
     *         @OA\Examples(example="tk", value="tk", summary="Turkmen"),
     *    ),
     * )
    */

    //TODO: Make otp code status true in order to make it expired or used
    public function confirmOTP(OTPConfirmRequest $request){
        $user = User::where('email', $request->login)->orWhere('phone', $request->login)->first();
        if($user){
            $otp =Otp::find($user->last_otp_id);
            if($request->otp == $otp->otp){
                $user->tokens()->delete();
                $user->token = $user->createToken('auth_token')->plainTextToken;
                return UserResource::make($user);
            }
            else{
                return response()->json([
                    'success'   => false,
                    'data'      => [
                        'message' => Lang::get('auth.otp_does_not_match')
                    ]
                ], 200);
            }
        }
        return response()->json([
            'message' => Lang::get('auth.email_or_phone_not_found')
        ], 404);
    }


}
