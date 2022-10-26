<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use Domain\Billings\Models\Billing;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PayController extends Controller
{
    public function pay(Request $request){
        $billing = Billing::find($request->id);
        $client = new Client();
        $response = $client->request('POST', 'https://mpi.gov.tm/payment/rest/register.do', [
            'connect_timeout' => 15,
            'timeout' => 15,
            'verify' => false,
            'form_params' => [
                'userName' => env('PAYMENT_GATEWAY_LOGIN'),
                'password' => env('PAYMENT_GATEWAY_PASSWORD'),
                'orderNumber' => $billing->id,
                'currency' => 934,
                'language' => 'ru',
                'amount' => $billing->amount*100,// summa v kopeykah
                'returnUrl' => route('payment-status', $billing->id),
            ]
        ]);
        $data = json_decode($response->getBody(), true);
        if($data['errorCode'] == 0){
            $billing->form_url = $data['formUrl'];
            $billing->error_code = 'REGISTERED';
            $billing->save();
            return Redirect::to($data['formUrl']);
        }
        else{
            return $data['errorCode'];
        }
    }
}
