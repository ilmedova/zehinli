<?php

namespace App\Http\Controllers\API\Game\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\LeaderResource;
use Domain\Users\Models\User;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/game/leaderboard",
     *     summary="Get list of prizes",
     *     tags = {"HomePage - Game"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *      @OA\Parameter(
     *         description="league_id",
     *         in="query",
     *         name="league_id",
     *         required=false,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="1", value="1", summary="1"),
     *         @OA\Examples(example="2", value="2", summary="2"),
     *    ),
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
     *      @OA\Parameter(
     *         description="cursor",
     *         in="query",
     *         name="cursor",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="next", value="next", summary="next"),
     *         @OA\Examples(example="previous", value="previous", summary="previous"),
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
    public function leaderboard(Request $request){
        $leaders = User::where('league_id', $request->league_id)->orderBy('total_xp', 'desc')->get();
        if($request->last_item_id){
            $last_index = $leaders->search(function($leader) {
                return $leader->id === request()->last_item_id;
            });
            $leaders = $leaders->toArray();
            switch($request->cursor){
                case 'previous':
                    $leaders = array_slice($leaders, $last_index-$request->per_page, $request->per_page);
                case 'next':
                    $leaders = array_slice($leaders, $last_index, $request->per_page);
            }
        }
        return LeaderResource::collection($leaders)->additional(['success' => true]);
    }
    /**
     * @OA\Get(
     *     path="/api/web/leagues",
     *     summary="Get a list of leagues",
     *     tags = {"Web"},
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
    */
}
