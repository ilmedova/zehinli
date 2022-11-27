<?php

namespace App\Http\Controllers\API\Account;

use App\Achievements\FirstWin;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\Account\AchievementResource;
use App\Http\Resources\API\Account\AchievementTypeResource;
use Assada\Achievements\Achievement;
use Assada\Achievements\Model\AchievementDetails;
use Domain\Achievements\Models\AchievementType;
use Illuminate\Http\Request;

class GetAchievementsController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/account/achievements",
     *     summary="Get achievements of the authorized user",
     *     tags = {"Account"},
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

    public function getAchievements(Request $request){
        $user = request()->user();

        $achivement_types_of_user_with_achievements = AchievementType::with(['achievements' => function($q){
            $user = request()->user();
            $user_achievements_ids = $user->achievements()->get('achievement_id')->toArray();
            $q->whereIn('id', $user_achievements_ids)->take(5)->get();
        }])->get();
        return AchievementTypeResource::collection($achivement_types_of_user_with_achievements)->additional(['success' => true]);;
    }

    /**
     * @OA\Post(
     *     path="/api/account/achievements-create",
     *     summary="Creates new achievement with provided data",
     *     tags={"Account"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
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
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\MediaType(
     *             mediaType="application/json",
     *                 @OA\Schema(
     *                      schema="Result",
     *                      title="Sample result",
     * 	                    @OA\Property(
     * 		                    property="id",
     * 		                    type="integer"
     * 	                    ),
     * 	                    @OA\Property(
     * 		                    property="name",
     * 		                    type="string"
     * 	                    ),
     *                      @OA\Property(
     * 		                    property="surname",
     * 		                    type="string"
     * 	                    ),
     *                      @OA\Property(
     * 		                    property="phone",
     * 		                    type="string"
     * 	                    ),
     *                 ),
     *             ),
     *             @OA\Examples(example="Result", value={"success": true, "data": {}}, summary="An result object."),
     *         )
     *     )
     * )
    */
    public function create(Request $request){
        $user = $request->user();
        $user->unlock(new FirstWin());

        return 'ok';
    }
}
