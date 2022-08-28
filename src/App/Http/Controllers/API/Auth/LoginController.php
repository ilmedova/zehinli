<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\LoginRequest;
use App\Http\Resources\UserResource;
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


class LoginController extends Controller
{

    public function login(LoginRequest $request){
        $user = User::where('email', $request->login)->orWhere('phone', $request->login)->first();
        if($user){
            if(!Hash::check(request()->password, $user->password)){
                return response()->json([
                    'message' => 'Unauthorized'
                ], 401);
            }
            Auth::attempt(['phone' => $user->phone, 'password' => $request->password]);
            $user->tokens()->delete();
            $user->token = $user->createToken('auth_token')->plainTextToken;
            return UserResource::make($user);
        }
        return response()->json([
            'message' => Lang::get('auth.email_or_phone_not_found')
        ], 404);

    }
}
