<?php

namespace App\Http\Controllers\API\Support;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Support\PostSupportRequest;
use App\Http\Resources\API\EmptyResource;
use Domain\Support\Models\Support;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/support/create",
     *     summary="Post support message",
     *     tags={"Support"},
     *      security={
     *          {"bearerAuth": {}}
     *     },
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                  @OA\Property(
     *                     property="phone",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="topic",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="text",
     *                     type="string"
     *                 ),
     *                 example={"phone": "+99362553499","topic": "Hello", "text": "Some text..."}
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
     *         @OA\Examples(example="1.1.5", value="1.1.5", summary="1.1.5"),
     *    ),
     *      @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
    */
    public function postSupport(PostSupportRequest $request){
        $data = $request->all();
        Support::create($data);
        return EmptyResource::make($request)->additional(['success' => true]);
    }
}
