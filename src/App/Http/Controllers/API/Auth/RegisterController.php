<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\RegisterRequest;
use App\Http\Resources\API\Auth\UserResource;
use Domain\Leagues\Models\League;
use Domain\Ranks\Models\Rank;
use Domain\Users\Models\User;

class RegisterController extends Controller
{

    /**
     * @OA\Post(
     *     path="/api/auth/register",
     *     summary="Creates new user with provided data",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="name",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="surname",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     type="string"
     *                 ),
     *                 example={"name": "Jessica", "surname": "Smith", "phone": 2553499}
     *             )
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

    public function register(RegisterRequest $request){
        $user = new User();
        $data = $request->only($user->getRegisterableFields());

        //set device for first time, others will be set by middleware DeviceUpdate.php
        $data['device'] = $request->header('X-device');

        //get default league set by admin
        $league = League::where('default', 1)->first();
        $data['league_id'] = $league->id;

        //get default rank set by admin
        $rank = Rank::where('default', 1)->first();
        $data['rank_id'] = $rank->id;

        //set default progress for new user
        $data['rank_progress'] = 0;
        $data['current_xp'] = 0;
        $data['total_xp'] = 0;
        $data['median_xp'] = 0;

        $user->fill($data);
        $user->save();

        return UserResource::make($user);
    }

}
