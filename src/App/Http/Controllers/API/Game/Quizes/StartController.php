<?php

namespace App\Http\Controllers\API\Game\Quizes;

use App\Http\Controllers\Controller;
use Domain\Questions\Models\Question;
use Illuminate\Http\Request;

class StartController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/game/quiz-start",
     *     summary="Get quiz list available this week with user stats if participated",
     *     tags={"HomePage - Game"},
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
     * )
    */
    public function start(Request $request){
        $user = $request->user();
        $league = $user->league;
        $questions = $this->generate_questions_for_user_league($league);

        //TODO: create user_quiz, user_questions

        return $questions;
    }

    public function generate_questions_for_user_league($league){
        $indexes_1 = Question::with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 1)->userHasNotAnswered()->inRandomOrder()->take($league->index_1)->get()->toArray();

        $indexes_2 = Question::with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 2)->userHasNotAnswered()->inRandomOrder()->take($league->index_2)->get()->toArray();

        $indexes_3 = Question::with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 3)->userHasNotAnswered()->inRandomOrder()->take($league->index_3)->get()->toArray();

        $indexes_4 = Question::with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 4)->userHasNotAnswered()->inRandomOrder()->take($league->index_4)->get()->toArray();

        $indexes_5 = Question::with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 5)->userHasNotAnswered()->inRandomOrder()->take($league->index_5)->get()->toArray();

        $questions = array_merge($indexes_1, $indexes_2, $indexes_3, $indexes_4, $indexes_5);
        $count = count($questions);
        if($count < 10){

            $needed_questions = 10 - $count;

            $questions_ids = array_map(function($question) {
                return $question['id'];
            }, $questions);

            $new_questions = Question::with(['variants' => function($q){
                $q->inRandomOrder()->get();
            }])->whereNotIn('id', $questions_ids)->userHasNotAnswered()->inRandomOrder()->take($needed_questions)->get()->toArray();

            $questions = array_merge($questions, $new_questions);
        }

        return $questions;
    }

}
