<?php

namespace App\Http\Controllers\API\Game\Quizes;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\Quiz\QuizWithStatResource as QuizQuizWithStatResource;
use App\Http\Resources\API\Game\QuizResource;
use App\Http\Resources\API\Game\QuizWithStatResource;
use App\Http\Resources\ErrorResource;
use Domain\Quizes\Models\Quiz;
use Domain\Users\Models\UserQuiz;
use Illuminate\Http\Request;

class IndexController extends Controller{

    /**
     * @OA\Get(
     *     path="/api/game/quiz-list",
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
    public function index(Request $request){
        try{
            $quizzeses_of_this_week = Quiz::with(['user_quizzes' => function($q){
                $user_id = request()->user()->id;
                $q->where('user_id', $user_id)->first();
            }])->thisWeek()->get();
            return QuizQuizWithStatResource::collection($quizzeses_of_this_week)->additional(['success' => true]);
        }
        catch(\Exception $e){
            return ErrorResource::make(['error_code' => $e->getCode(), 'message' => $e->getMessage()]);
        }
    }

}
