<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Billing\SubscriptionResource;
use App\Http\Resources\ErrorResource;
use Domain\Pricings\Models\Pricing;
use Domain\Users\Models\UserPricing;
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
        $user_plan = UserPricing::create([
            'user_id'       => $user->id,
            'pricing_id'    => $request->id,
            'start_date'    => Carbon::now()->toDateString(),
            'end_date'      => Carbon::now()->addDays($pricing_plan->time)
        ]);
        return SubscriptionResource::make($user_plan);
    }
}
