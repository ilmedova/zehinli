<?php

namespace App\Http\Middleware;

use App\Exceptions\Application\ErrorMessages;
use App\Http\Resources\ErrorResource;
use Carbon\Carbon;
use Closure;
use Domain\Billings\Models\Billing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckPlanSubscription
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
        $user = $request->user();
        $bill = Billing::where('user_id', $user->id)->where('is_paid', 1)->with(['plan' => function($q){
            $q->where('start_date', '<', Carbon::today())->where('end_date', '>', Carbon::today())->get();
        }])->get();
        if(count($bill) > 0){
            return $next($request);
        }
        $paid_quiz = Billing::where('user_id', $user->id)->where('quiz_id', $request->quiz_id)->where('is_paid', 1)->first();
        if($paid_quiz){
            return $next($request);
        }
        $error = ErrorMessages::PAYMENT_REQUIRED;
        return ErrorResource::make($error);
    }
}
