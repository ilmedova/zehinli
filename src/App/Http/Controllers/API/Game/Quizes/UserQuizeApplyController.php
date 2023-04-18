<?php

namespace App\Http\Controllers\API\Game\Quizes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Domain\Quizes\Models\UserQuizeApply;

class UserQuizeApplyController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/game/quiz-apply",
     *     summary="Apply to quize",
     *     tags={"Competitive quizes"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *      @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="quiz_id",
     *                     type="integer"
     *                 ),
     *                 example={"quiz_id": 1}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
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
     *         @OA\Examples(example="1.1.5", value="1.1.5", summary="1.1.5"),
     *    ),
     * )
    */
    public function apply_to_quiz(Request $request){

        $user_applied = UserQuizeApply::where('user_id', $request->user()->id)->where('quiz_id',$request->quiz_id)->first();
        if($user_applied){
            return response()->json(['status' => false, 'message' => Lang::get('message.user_applied')]);
        }
        UserQuizeApply::create([
            "user_id"   =>  $request->user()->id,
            "quiz_id"  =>  $request->quiz_id,
        ]);

        return response()->json(['status' => true, 'message' => Lang::get('message.applied_to_quiz')]);
    }
}
