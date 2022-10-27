<?php

namespace App\Http\Controllers\API\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Billing\BillingResource;
use Domain\Billings\Models\Billing;
use Illuminate\Http\Request;

class GenerateController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/billing/generate",
     *     summary="Confirm received otp",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="login",
     *                     oneOf={
     *                          @OA\Schema(type="email", description="email"),
     *                          @OA\Schema(type="string", description="phone"),
     *                     }
     *                 ),
     *                 @OA\Property(
     *                     property="otp",
     *                     type="string"
     *                 ),
     *                 example={"login": "2553499", "otp": 34567}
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
    public function generate(Request $request){
        $user = $request->user();
        $billing = Billing::create([
            'user_id'       => $user->id,
            'quiz_id'       => $request->quiz_id,
            'is_paid'       => false,
            'error_code'    => null,
            'error_message' => null,
            'amount'        => $request->amount,
            'form_url'      => null,
        ]);
        return BillingResource::make($billing);
    }
}
