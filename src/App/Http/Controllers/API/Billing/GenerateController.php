<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Billing\BillingResource;
use App\Http\Resources\ErrorResource;
use Domain\Billings\Models\Billing;
use Domain\Quizes\Models\Quiz;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class GenerateController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/billing/generate",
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
     *                     property="quiz_id",
     *                     type="integer"
     *                 ),
     *                 example={"quiz_id": "1"}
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
     *    @OA\Parameter(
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
    public function generate(Request $request){
        try{
            $user = $request->user();
            $quiz = Quiz::find($request->quiz_id);
            $billing = Billing::where('quiz_id', $quiz->id)->where('user_id', $user->id)->first();
            if($billing == null){
                if($quiz){
                    $billing = Billing::create([
                        'user_id'       => $user->id,
                        'quiz_id'       => $quiz->id,
                        'is_paid'       => false,
                        'error_code'    => null,
                        'error_message' => null,
                        'amount'        => $quiz->price,
                        'form_url'      => null,
                        'status'        => 'pending',
                        'orderNumber'   => null
                    ]);
                }
                else{
                    $error['error_code'] = "404";
                    $error['message'] = "NOT_FOUND";
                    return ErrorResource::make($error);
                }
            }
            if($billing){
                if($billing->form_url == null){
                    $client = new Client();
                    $response = $client->post('https://mpi.gov.tm/payment/rest/register.do', [
                        'verify' => false,
                        'connect_timeout' => 15,
                        'timeout' => 15,
                        'form_params' => [
                            'password'  => 'Snd623Jhs7Psv36',
                            'userName'  => '101211007762',
                            'pageView'  => 'DESKTOP',
                            'sessionTimeoutSecs' => 600,
                            'description' => 'zehinli_payment',
                            'orderNumber' => $billing->id ,
                            'amount'    => 0.1 * 100,
                            'currency'  => '934',
                            'language'  => 'ru',
                            'returnUrl' => 'http://zehinli.com.tm/billing/complete-payment',
                            'failUrl'   => 'http://zehinli.com.tm/failed-payment'
                        ],
                    ]);
                    $data = json_decode($response->getBody(), true);
                    if($data['errorCode'] == 0){
                        $billing->form_url = $data['formUrl'];
                        $billing->orderNumber = $data['orderId'];
                        $billing->error_code = 'REGISTERED';
                        $billing->status = 'pending';
                        $billing->save();
                        return BillingResource::make($billing);
                    }
                    else{
                        $error['error_code'] = $data['errorCode'];
                        $error['message'] = $data['errorMessage'];
                        return ErrorResource::make($error);
                    }
                }
                return BillingResource::make($billing);
            }
            $error['error_code'] = "404";
            $error['message'] = "NOT_FOUND";
            return ErrorResource::make($error);

        }
        catch(\Exception $e){
            $error['error_code'] = $e->getCode();
            $error['message'] = $e->getMessage();
            return ErrorResource::make($error);
        }

    }
}
