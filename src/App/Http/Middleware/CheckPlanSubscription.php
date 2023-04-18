<?php

namespace App\Http\Middleware;

use App\Exceptions\Application\ErrorMessages;
use App\Http\Resources\ErrorResource;
use Carbon\Carbon;
use Closure;
use Domain\Billings\Models\Billing;
use Domain\Users\Models\UserPricing;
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
        //payment check
        $bill = Billing::where('user_id', $request->user()->id)->where('is_paid', 1)->where('is_gift', false)->with(['plan' => function($q){
            $q->where('start_date', '<', Carbon::today())->where('end_date', '>', Carbon::today())->get();
        }])->get();

        if(count($bill) > 0){
            return $next($request);
        }

        //Gift tarif check

        $billing = UserPricing::where('start_date', '<=', Carbon::today())
                                ->where('end_date', '>=', Carbon::today())
                                ->where('is_gift', true)
                                ->where('user_id', $request->user()->id)->first();
        if($billing) return $next($request);

        // quize payment check
        $paid_quiz = Billing::where('user_id', $user->id)->where('quiz_id', $request->quiz_id)->where('is_paid', 1)->first();
        if($paid_quiz){
            return $next($request);
        }

        $error = ErrorMessages::PAYMENT_REQUIRED;
        return ErrorResource::make($error);
    }
}
