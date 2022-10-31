<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use Domain\Billings\Models\Billing;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PayController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/billing/register-payment",
     *     summary="Generate bill",
     *     tags={"Billing"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="id",
     *                     type="integer"
     *                 ),
     *                 example={"id": "1"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     *      @OA\Parameter(
     *         description="Localization",
     *         in="header",
     *         name="X-Localization",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="ru", value="ru", summary="Russian"),
     *         @OA\Examples(example="tk", value="tk", summary="Turkmen"),
     *    ),
     *     @OA\Parameter(
     *         description="Device",
     *         in="header",
     *         name="X-device",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="android", value="android", summary="Android"),
     *         @OA\Examples(example="ios", value="ios", summary="iOS"),
     *         @OA\Examples(example="web", value="web", summary="Web"),
     *    ),
     * )
    */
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
                'returnUrl' => route('complete-payment', $billing->id),
            ]
        ]);
        $data = json_decode($response->getBody(), true);
        if($data['errorCode'] == 0){
            $billing->form_url = $data['formUrl'];
            $billing->error_code = 'REGISTERED';
            $billing->save();
            return $data['formUrl'];
        }
        else{
            return $data['errorCode'];
        }
    }
}
