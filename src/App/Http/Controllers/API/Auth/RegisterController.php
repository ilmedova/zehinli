<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{

    public function register(RegisterRequest $request){
        $user = new User();
        $data = $request->only($user->getFillable());
        $data['password'] = Hash::make($request->password);
        $user->fill($data);
        $user->save();
        $user->token = $user->createToken('auth_token')->plainTextToken;
        return UserResource::make($user);
    }

}
