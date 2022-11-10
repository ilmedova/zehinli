<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Billing\BillingResource;
use Domain\Billings\Models\Billing;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/billing/history",
     *     summary="Get list of bills",
     *     tags = {"Billing"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *      @OA\Parameter(
     *         description="last_item_id",
     *         in="query",
     *         name="last_item_id",
     *         required=false,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="1", value="1", summary="1"),
     *         @OA\Examples(example="2", value="2", summary="2"),
     *    ),
     *      @OA\Parameter(
     *         description="per_page",
     *         in="query",
     *         name="per_page",
     *         required=false,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="1", value="1", summary="1"),
     *         @OA\Examples(example="2", value="2", summary="2"),
     *    ),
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
     * )
    */
    public function history(Request $request){
        $user = request()->user();
        $user_bills_ids = $user->bills()->get('id')->toArray();
        return $user_bills_ids;

        $bills = Billing::whereIn('id', $user_bills_ids)->orderBy('created_at', 'desc');

        if($request->last_item_id){
            $bills = $bills->where('id', '>', $request->last_item_id);
        }

        return BillingResource::collection($bills->paginate($request->per_page ?? 10));
    }
}
