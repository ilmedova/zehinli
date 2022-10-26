<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Billing\BillingResource;
use Domain\Billings\Models\Billing;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    public function detail(Request $request){
        return BillingResource::make(Billing::where('id', $request->billing_id)->where('user_id', $request->user()->id)->first());
    }
}
