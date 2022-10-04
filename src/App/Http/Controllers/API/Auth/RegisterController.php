<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\RegisterRequest;
use App\Http\Resources\API\Auth\UserResource;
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
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             oneOf={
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
     *                      @OA\Property(
     * 		                    property="email",
     * 		                    type="string"
     * 	                    )
     *                 ),
     *                 @OA\Schema(type="boolean")
     *             },
     *             @OA\Examples(example="result", value={"success": true}, summary="An result object."),
     *             @OA\Examples(example="bool", value=false, summary="A boolean value."),
     *         )
     *     )
     * )
    */

    public function register(RegisterRequest $request){
        $user = new User();
        $data = $request->only($user->getRequestable());
        $data['device'] = $request->header('X-device');
        $data['league_id'] = 1;
        $data['rank_id'] = 1;
        $data['rank_progress'] = 0;
        $data['current_xp'] = 0;
        $data['total_xp'] = 0;
        $user->fill($data);
        $user->save();
        $rank = Rank::orderBy('id', 'asc')->first();
        //$user->rank()->associate($rank);
        //return $user;
        return UserResource::make($user);
    }

}
