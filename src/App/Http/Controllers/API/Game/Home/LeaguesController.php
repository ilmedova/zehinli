<?php

namespace App\Http\Controllers\API\Game\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\Home\APILeagueResource;
use App\Http\Resources\API\Game\LeagueResource;
use Domain\Leagues\Models\League;
use Domain\Users\Models\User;
use Illuminate\Http\Request;

class LeaguesController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/game/list-leagues",
     *     summary="Get list of leagues",
     *     tags = {"HomePage - Game"},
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
    public function leagues(Request $request){
        $leagues = League::get()->toArray();
        $final_response = [];
        foreach($leagues as $league){
            $leaders = User::where('league_id', $league['id'])->orderBy('total_xp', 'desc')->take(3)->get();
            $league['leaders'] = $leaders;
            array_push($final_response, $league);
        }
        return APILeagueResource::collection($final_response)->additional(['success' => true]);
    }
}
