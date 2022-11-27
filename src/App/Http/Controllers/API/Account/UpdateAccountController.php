<?php

namespace App\Http\Controllers\API\Account;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Auth\UserResource;
use Illuminate\Http\Request;

class UpdateAccountController extends Controller
{
    /**
     * @OA\Patch(
     *     path="/api/account/update",
     *     summary="Update the authorized user",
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
     *      @OA\RequestBody(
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
     *                 example={"name": "Mahri", "surname": "Ilmedova"}
     *             )
     *         )
     *     ),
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
     *                 ),
     *             ),
     *             @OA\Examples(example="Result", value={"success": true, "data": {}}, summary="An result object."),
     *         )
     *     )
     * )
    */

    public function updateAccount(Request $request){
        $user = $request->user();
        $data = $request->only($user->getUpdatableFields());

        $user->fill($data);
        $user->save();

        return UserResource::make($user);
    }
}
