<?php

namespace App\Http\Controllers\API\Onboarding\Quotes;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Quotes\QuoteResource;
use Domain\Quotes\Models\Quote;
use Illuminate\Http\Request;

class RandomQuoteController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/quote/get-random",
     *     summary="Get random quote",
     *     tags={"Onboarding"},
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
     * )
    */
    public function randomQuote(){
        return QuoteResource::make(Quote::inRandomOrder()->first());
    }
}
