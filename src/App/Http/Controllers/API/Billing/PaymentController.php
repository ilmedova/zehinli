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
     *         @OA\Examples(example="ef4acd8c-8a9f-496c-9a19-7e9cfcbe9dcc", value="ef4acd8c-8a9f-496c-9a19-7e9cfcbe9dcc", summary="ef4acd8c-8a9f-496c-9a19-7e9cfcbe9dcc")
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
     *   @OA\Parameter(
     *         description="Version",
     *         in="header",
     *         name="X-Version",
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
                $bill->is_paid = true;
                $bill->status = 'paid';
                $bill->error_code = $data['ErrorCode'];
                $bill->error_message = $data['ErrorMessage'];
                $bill->save();
                return view('payment.success');
            }
            else{
                $bill->is_paid = false;
                $bill->status = 'failed';
                $bill->error_code = $data['ErrorCode'];
                $bill->error_message = $data['ErrorMessage'];
                $bill->save();
                return view('payment.failed');
            }
        }
        $error['error_code'] = "404";
        $error['message'] = "NOT_FOUND";
        return ErrorResource::make($error);
    }
}
