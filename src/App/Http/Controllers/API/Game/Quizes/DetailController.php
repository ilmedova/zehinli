<?php

namespace App\Http\Controllers\API\Game\Quizes;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\Quiz\QuizWithStatResource;
use App\Http\Resources\ErrorResource;
use Domain\Quizes\Models\Quiz;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/game/quiz-details",
     *     summary="Get quiz list available this week with user stats if participated",
     *     tags={"Competitive quizes"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     *      @OA\Parameter(
     *         description="Quiz id",
     *         in="query",
     *         name="quiz_id",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="1", value="1", summary="1"),
     *         @OA\Examples(example="2", value="2", summary="2"),
     *    ),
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
    public function detail(Request $request){
        $quiz = Quiz::with(['user_quizzes' => function($q){
            $user_id = request()->user()->id;
            $q->where('user_id', $user_id)->first();
        }])->find($request->quiz_id);
        if($quiz){
            return QuizWithStatResource::make($quiz);
        }
        else{
            $error['code'] = 'NOT_FOUND';
            $error['message'] = 'NOT_FOUND';
            return ErrorResource::make($error);
        }
    }
}
