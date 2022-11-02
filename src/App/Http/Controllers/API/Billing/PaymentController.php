<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use Domain\Billings\Models\Billing;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/billing/complete-payment",
     *     summary="Complete payment of the bill",
     *     tags={"Billing"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *      @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *      ),
     *      @OA\Parameter(
     *         description="id",
     *         in="query",
     *         name="id",
     *         required=true,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="1", value="1", summary="1"),
     *         @OA\Examples(example="2", value="2", summary="2"),
     *         @OA\Examples(example="3", value="3", summary="3"),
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
    public function completePayment(Request $request){
        $bill = Billing::find($request->id);
        if($bill){
            $client = new Client();
            $response = $client->request('POST', 'https://mpi.gov.tm/payment/rest/getOrderStatus.do', [
                'verify' => false,
                'connect_timeout' => 15,
                'timeout' => 15,
                'form_params' => [
                    'userName' => "101211007762",
                    'password' => "Snd623Jhs7Psv36",
                    'orderId' => '8a306ff0-4700-4c24-a527-dcbb1bc199f1',
                ]
            ]);
            $data = json_decode($response->getBody(), true);
            return $data;
        }
        $error['error_code'] = "404";
        $error['message'] = "NOT_FOUND";
        return ErrorResource::make($error);
    }
}
