<?php

namespace App\Http\Middleware;

use Closure;
use Domain\Users\Models\User;
use Illuminate\Http\Request;

class DeviceUpdate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user_id = $request->user()->id;
        $user = User::find($user_id);
        if($user){
            $user->device = ($request->hasHeader('X-device')) ? $request->header('X-device') : 'android';
            $user_with_token = User::where('fcm_token', $request->header('X-fcm-token'))->first();
            if($user_with_token && $user_with_token->id != $user_id){
                $user_with_token->fcm_token = null;
                $user_with_token->save();
            }
            if($user->fcm_token == null){
                $user->fcm_token = $request->header('X-fcm-token');
                $user->save();
            }
        }
        return $next($request);
    }
}
