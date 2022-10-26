<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function completePayment(Request $request){
        //TODO: Complete payment via returning url, check the status and change the status of billing if payment wass successful
        //TODO: Generate and show the page with deep-link in the app, redirect user to his billing detail
    }
}
