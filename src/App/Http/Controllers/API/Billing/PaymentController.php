<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Billing\BillingResource;
use App\Http\Resources\ErrorResource;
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
     *         description="orderId",
     *         in="query",
     *         name="orderId",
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
        $bill = Billing::where('orderNumber', $request->orderId)->first();
        if($bill){
            $client = new Client();
            $response = $client->request('POST', 'https://mpi.gov.tm/payment/rest/getOrderStatus.do', [
                'verify' => false,
                'connect_timeout' => 15,
                'timeout' => 15,
                'form_params' => [
                    'userName' => "101211007762",
                    'password' => "Snd623Jhs7Psv36",
                    'orderId' => $bill->orderNumber,
                ]
            ]);
            $data = json_decode($response->getBody(), true);
            if($data['ErrorCode'] == 0){
                $billing->is_paid = true;
                $billing->status = 'paid';
                $billing->error_code = $data['ErrorCode'];
                $billing->error_message = $data['ErrorMessage'];
                $billing->save();
                return BillingResource::make($billing);
            }
            else{
                $billing->is_paid = false;
                $billing->status = 'failed';
                $billing->error_code = $data['ErrorCode'];
                $billing->error_message = $data['ErrorMessage'];
                $billing->save();
                return BillingResource::make($billing);
            }
        }
        $error['error_code'] = "404";
        $error['message'] = "NOT_FOUND";
        return ErrorResource::make($error);
    }
}
