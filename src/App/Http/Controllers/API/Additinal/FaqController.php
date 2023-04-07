<?php

namespace App\Http\Controllers\API\Additinal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Domain\Faqs\Models\Faq;
use App\Http\Resources\API\Additinal\FaqCollection;

class FaqController extends Controller
{
     /**
     * @OA\Get(
     *     path="/api/faqs",
     *     summary="Get list of faq",
     *     tags = {"Faqs"},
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
     *    @OA\Parameter(
     *         description="Version",
     *         in="header",
     *         name="X-Version",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="1.1.5", value="1.1.5", summary="1.1.5"),
     *    ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
     */
    public function faqs(){

        return FaqCollection::collection(Faq::get())->collection;
    }
}
