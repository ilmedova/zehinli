<?php

namespace App\Http\Controllers\API\Game\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\LeaderResource;
use Domain\Users\Models\User;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/web/leaderboard",
     *     summary="Get leaderboard of given league_id",
     *     tags = {"Web"},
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
     *         description="page",
     *         in="query",
     *         name="page",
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
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
    */
    public function leaderboard(Request $request){
        $leaders = User::where('league_id', $request->league_id)->orderBy('total_xp', 'desc')->paginate($request->per_page);
        return LeaderResource::collection($leaders)->additional(['sucess' => true]);
    }

}
