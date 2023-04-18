<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Domain\Billings\Models\Billing;
use Domain\Users\Models\UserPricing;
use App\Http\Resources\API\Billing\BillingGiftSentResource;
use App\Http\Resources\API\Billing\BillingGiftReceiveResource;
use App\Http\Resources\ErrorResource;
use Carbon\Carbon;
use DB;

class GiftController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/billing/gift-sender-list",
     *     summary="Get list of gift receiver users, paginate by 10(Kime men gift ugradan bolsam shonun list-y, eger yok bolsa plan empty array baryar)",
     *     tags = {"Billing-Gift"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *     @OA\Parameter(
     *         description="Localization",
     *         in="header",
     *         name="X-Localization",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="ru", value="ru", summary="Russian"),
     *         @OA\Examples(example="tk", value="tk", summary="Turkmen"),
     *    ),
     *    @OA\Parameter(
     *         description="Device",
     *         in="header",
     *         name="X-device",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="android", value="android", summary="Android"),
     *         @OA\Examples(example="ios", value="ios", summary="iOS"),
     *         @OA\Examples(example="web", value="web", summary="Web"),
     *    ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     *     @OA\Parameter(
     *         description="Version",
     *         in="header",
     *         name="X-Version",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="1.1.5", value="1.1.5", summary="1.1.5"),
     *    ),
     * )
    */
    public function sender_list(Request $request){

        // get all gift that was sent with receiver user
        $bills = Billing::where('user_id', $request->user()->id)->where('is_gift', true)->with(['plan' => function($q){
            $q->where('external_user_mode', 'receiver')->where('is_gift', true)->get();
        }])->paginate(10);

        return BillingGiftSentResource::collection($bills);
    }

    /**
     * @OA\Get(
     *     path="/api/billing/gift-receiver-list",
     *     summary="Get user gifts that show who send, and show status of payment gift, if payment was unsuccessfully that case billing status is false, and there have gift status which show activated or not, paginate by 10(Kimden men gift alan bolsa shonun list-y, eger yok bolsa plan empty array baryar)",
     *     tags = {"Billing-Gift"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *     @OA\Parameter(
     *         description="Localization",
     *         in="header",
     *         name="X-Localization",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="ru", value="ru", summary="Russian"),
     *         @OA\Examples(example="tk", value="tk", summary="Turkmen"),
     *    ),
     *    @OA\Parameter(
     *         description="Device",
     *         in="header",
     *         name="X-device",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="android", value="android", summary="Android"),
     *         @OA\Examples(example="ios", value="ios", summary="iOS"),
     *         @OA\Examples(example="web", value="web", summary="Web"),
     *    ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     *     @OA\Parameter(
     *         description="Version",
     *         in="header",
     *         name="X-Version",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="1.1.5", value="1.1.5", summary="1.1.5"),
     *    ),
     * )
    */
    public function receiver_list(Request $request){

        //if auth user gift receiver
        $user_gifts = UserPricing::where('external_user_id', $request->user()->id)
                                ->where('is_gift', true)
                                ->where('external_user_mode', 'receiver')
                                ->orderBy('created_at', 'desc')->pluck('id');
        //get all user gift billigs that show who send, and show status of payment gift

        $bills = Billing::whereIn('plan_id', $user_gifts)->with('plan')->paginate(10);
         return BillingGiftReceiveResource::collection($bills);
    }
    /**
     * @OA\Post(
     *     path="/api/billing/gift-activate",
     *     summary="Activate gift",
     *     tags={"Billing-Gift"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="billing_id",
     *                     type="integer"
     *                 ),
     *                 example={"billing_id": "1"}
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
    public function gift_activate(Request $request){

        $bill = Billing::find($request->billing_id);

        if($bill->is_paid==1 && $bill->status=='paid' && $bill->is_gift==true){

            $receiver_gift = UserPricing::where('billing_id', $request->billing_id)
                                        ->where('user_id', $request->user()->id)
                                        ->where('is_gift', true)
                                        ->whereNull('start_date')
                                        ->whereNull('end_date')
                                        ->first();
            if($receiver_gift){
                $receiver_gift->start_date = Carbon::now()->toDateString();
                $receiver_gift->end_date = Carbon::now()->addDays($bill->plan->price->time);
                $receiver_gift->save();

                $error['error_code'] = "200";
                $error['message'] = "GIFT_ACTIVATED_SUCCESSFULLY";
                return ErrorResource::make($error);
            }

        }else{
            $error['error_code'] = "500";
            $error['message'] = "PAYMENT_NOT_FINISH_SUCCESSFULLY";
            return ErrorResource::make($error);
        }
    }

}
