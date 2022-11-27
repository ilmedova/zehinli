<?php

namespace App\Http\Middleware;

use App\Http\Resources\ErrorResource;
use Closure;
use Domain\Versions\Models\Version;
use Illuminate\Http\Request;

class CheckVersion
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
        $update = false;
        $version = $request->header('X-Version');
        $version_numbers = explode('.', $version);
        $latestVersion = Version::orderBy('created_at', 'DESC')->first();
        if($latestVersion->status == "issue"){
            $error['error_code'] = '500';
            $error['message'] = $latestVersion->comments;
            return ErrorResource::make($error);
        }
        $latest_numbers = explode('.', $latestVersion->version);
        for($i=0; $i<2; $i++){
            if($i == 0){
                if((int)$latest_numbers[$i] > (int)$version_numbers[$i]){
                    $update = true;
                }
            }
            else{
                if((int)$latest_numbers[$i] > (int)$version_numbers[$i]){
                    if((int)$latest_numbers[$i-1] >= (int)$version_numbers[$i-1]){
                        $update = true;
                    }
                }
            }
        }
        if($update){
            $error['error_code'] = '500';
            $error['message'] = $latestVersion->comments;
            return ErrorResource::make($error);
        }
        return $next($request);
    }
}
