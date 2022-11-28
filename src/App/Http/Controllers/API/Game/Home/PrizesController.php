<?php

namespace App\Http\Controllers\API\Game\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\PrizeResource;
use Domain\Prizes\Models\Prize;
use Illuminate\Http\Request;

class PrizesController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/game/list-prizes",
     *     summary="Get list of prizes",
     *     tags = {"HomePage - Game"},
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
     *   @OA\Parameter(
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
    public function prizes(Request $request){
        $prizes = Prize::where('main_screen', 1)->orderBy('id', 'asc')->paginate($request->per_page ?? 10);
        return PrizeResource::collection($prizes)->additional(['success' => true]);
    }
}
