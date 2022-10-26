<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Billing\BillingResource;
use Domain\Billings\Models\Billing;
use Illuminate\Http\Request;

class GenerateController extends Controller
{
    public function generate(Request $request){
        $user = $request->user();
        $billing = Billing::create([
            'user_id'       => $user->id,
            'quiz_id'       => $request->quiz_id,
            'is_paid'       => false,
            'error_code'    => null,
            'error_message' => null,
            'amount'        => $request->amount,
            'form_url'      => null,
        ]);
        return BillingResource::make($billing);
    }
}
