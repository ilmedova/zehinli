<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Billing\BillingResource;
use App\Http\Resources\API\Billing\SubscriptionResource;
use App\Http\Resources\ErrorResource;
use Carbon\Carbon;
use Domain\Billings\Models\Billing;
use Domain\Pricings\Models\Pricing;
use Domain\Users\Models\User;
use Domain\Users\Models\UserPricing;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class GeneratePlanResource extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/billing/generate-plan",
     *     summary="Generate bill for pricing plan payment",
     *     tags={"Billing"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="plan_id",
     *                     type="integer"
     *                 ),
     *                 example={"plan_id": "2"}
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
     *         @OA\Examples(example="1.1.5", value="1.1.5", summary="1.1.5"),
     *    ),
     * )
    */
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $pricing_plan = Pricing::find($request->plan_id);
        if($pricing_plan->price == 0 && UserPricing::where('user_id', $user->id)->where('pricing_id', $pricing_plan->id)->first() != null){
            $error['error_code'] = 403;
            $error['message'] = 'Eyyam ulanyldy';
            return ErrorResource::make($error);
        }
        if($pricing_plan->is_gift){

            $gift_get_user = User::where('email', $request->email)->first();//gift almaly user
            if($gift_get_user){
                // gift ugratyan adam
                $user_plan = UserPricing::create([
                    'user_id'       => $user->id,
                    'pricing_id'    => $pricing_plan->id,
                    'start_date'    => null,                     // null if is_gift false
                    'end_date'      => null,                     // null if is_gift false
                    'external_user_id' => $gift_get_user->id,    //almaly_adam id | iberen adam id'
                    'external_user_mode' => 'receiver',          //['sender', 'receiver']
                    'is_gift' => true,                           // true|false
                    'paid_at'=> \Carbon\Carbon::now()
                ]);
                // gift alyan adam
                $user_gift_plan = UserPricing::create([
                    'user_id'       => $gift_get_user->id,
                    'pricing_id'    => $pricing_plan->id,
                    'start_date'    => null,                     // null if is_gift false
                    'end_date'      => null,                     // null if is_gift false
                    'external_user_id' => $user->id,            //almaly_adam id | iberen adam id'
                    'external_user_mode' => 'sender',          //['sender', 'receiver']
                    'is_gift' => true,                           // true|false
                    'paid_at'=> null
                ]);
            }else{
                return "User Not Found";
            }

        }else{

            $user_plan = UserPricing::create([
                'user_id'       => $user->id,
                'pricing_id'    => $pricing_plan->id,
                'start_date'    => Carbon::now()->toDateString(),
                'end_date'      => Carbon::now()->addDays($pricing_plan->time)
            ]);
        }

        $billing = Billing::create([
            'payment_type'  => 'pp',
            'user_id'       => $user->id,
            'quiz_id'       => null,
            'plan_id'       => $user_plan->id,
            'is_paid'       => false,
            'error_code'    => null,
            'error_message' => null,
            'amount'        => $pricing_plan->price,
            'form_url'      => null,
            'status'        => 'pending',
            'orderNumber'   => null,
            'is_gift'       => $pricing_plan->is_gift
        ]);
        $user_plan->billing_id = $billing->id;
        if($user_gift_plan) $user_gift_plan->billing_id = $billing->id;
        $client = new Client();
        $response = $client->post('https://mpi.gov.tm/payment/rest/register.do', [
            'verify' => false,
            'connect_timeout' => 15,
            'timeout' => 15,
            'form_params' => [
                'password'              => 'Snd623Jhs7Psv36',
                'userName'              => '101211007762',
                'pageView'              => 'DESKTOP',
                'sessionTimeoutSecs'    => 600,
                'description'           => 'zehinli_payment',
                'orderNumber'           => $billing->id ,
                'amount'                => 0.1 * 100,
                'currency'              => '934',
                'language'              => 'ru',
                'returnUrl'             => 'http://zehinli.com.tm/billing/complete-payment',
                'failUrl'               => 'http://zehinli.com.tm/failed-payment'
            ],
        ]);
        $data = json_decode($response->getBody(), true);
        // $data['errorCode'] = 0;
        // $data['formUrl'] = 'mpi.gov.tm';
        // $data['orderId'] = 1;
        if($data['errorCode'] == 0){
            $billing->form_url = $data['formUrl'];
            $billing->orderNumber = $data['orderId'];
            $billing->error_code = 'REGISTERED';
            $billing->status = 'pending';
            $billing->save();
            return BillingResource::make($billing);
        }
        return BillingResource::make($billing);
    }
}
