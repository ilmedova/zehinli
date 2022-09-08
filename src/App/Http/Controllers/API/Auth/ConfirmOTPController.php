<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\Otp;
use Domain\Users\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;


 /**
 * @OA\Info(
 *     version="1.0",
 *     title="Zehinli Portal API"
 * )
 *  @OA\PathItem(path="/api")
 */


class ConfirmOTPController extends Controller
{
    public function confirmOTP(LoginRequest $request){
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
                        'message' => Lang::get('auth.otp_doesnt_match')
                    ]
                ], 200);
            }
        }
        return response()->json([
            'message' => Lang::get('auth.email_or_phone_not_found')
        ], 404);
    }
}
