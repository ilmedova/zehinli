<?php

namespace App\Http\Controllers\API\Account;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Account\AchievementResource;
use App\Http\Resources\ErrorResource;
use Assada\Achievements\Model\AchievementDetails;
use Illuminate\Http\Request;

class ListAchievementsController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/account/list-achievements",
     *     summary="Get list of achievements of the authorized user",
     *     tags = {"Account"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *      @OA\Parameter(
     *         description="category_id",
     *         in="query",
     *         name="category_id",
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

    public function listAchievements(Request $request){
        $user = request()->user();
        $user_achievements_ids = $user->achievements()->get('achievement_id')->toArray();

        $achievements = AchievementDetails::where('achivementtype_id', $request->category_id)
                            ->whereIn('id', $user_achievements_ids)->orderBy('id', 'asc')->paginate($request->per_page ?? 10);

        if($achievements){
            return AchievementResource::collection($achievements)->additional(['success' => true]);
        }
        $error['error_code'] = "500";
        $error['message'] = "EMPTY ARRAY! NOTHING IN THE LIST";
        return ErrorResource::make($error)->additional(['success' => false]);;
    }
}
