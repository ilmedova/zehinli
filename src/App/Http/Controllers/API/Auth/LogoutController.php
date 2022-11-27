<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\EmptyResource;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/auth/logout",
     *     summary="Logout the authorized user",
     *     tags = {"Auth"},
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
     *             @OA\Examples(example="Result", value={"success": true, "data": {}}, summary="Null result object."),
     *         )
     *     )
     * )
    */
    public function logout(Request $request){
        $user = $request->user();
        $user->fcm_token = null;
        $user->tokens()->delete();
        $user->save();

        return EmptyResource::make()->additional(['success' => true]);
    }
}
