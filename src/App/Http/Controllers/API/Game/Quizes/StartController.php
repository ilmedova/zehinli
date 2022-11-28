<?php

namespace App\Http\Controllers\API\Game\Quizes;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Game\StartQuizRequest;
use App\Http\Resources\API\Game\Quiz\StartQuizResource;
use App\Http\Resources\ErrorResource;
use Domain\Billings\Models\Billing;
use Domain\Questions\Models\Question;
use Domain\Quizes\Models\Quiz;
use Domain\Users\Models\UserQuestion;
use Domain\Users\Models\UserQuiz;
use Illuminate\Http\Request;

class StartController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/game/quiz-start",
     *     summary="Start the quiz",
     *     tags={"HomePage - Game"},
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
    public function start(StartQuizRequest $request){
        try{
            $user = $request->user();
            $league = $user->league;
            $quiz = Quiz::find($request->quiz_id);

            $payed_quiz = Billing::where('user_id', $user->id)->where('quiz_id', $quiz->id)->where('is_paid', 1)->first();
            if($payed_quiz == null){
                $error['error_code'] = 'QUIZ_NOT_PAID';
                $error['message'] = 'QUIZ_NOT_PAID';
                return ErrorResource::make($error);
            }

            $user_quiz_existence_check = UserQuiz::where('quiz_id', $quiz->id)->where('user_id', $user->id)->first();
            if($user_quiz_existence_check != null){
                $error['error_code'] = 500;
                $error['message'] = 'already exists';
                return ErrorResource::make($error);
            }

            $questions = $this->generate_questions_for_user_league($league);
            if(count($questions) < 10){
                $error['error_code'] = 500;
                $error['message'] = 'not enoguh questions were generated';
                return ErrorResource::make($error);
            }

            $total_xp_of_generated_question = 0;

            foreach($questions as $question){
                UserQuestion::create([
                    'user_id'           => $user->id,
                    'question_id'       => $question['id'],
                    'is_correct_answer' => false,
                    'quiz_id'           => $quiz->id
                ]);
                $total_xp_of_generated_question = $total_xp_of_generated_question + (int)$question['xp'];
            }

            UserQuiz::create([
                'wrong_count'   => 0,
                'right_count'   => 0,
                'user_id'       => $user->id,
                'quiz_id'       => $quiz->id,
                'time_spent'    => 0,
                'max_xp'        => $total_xp_of_generated_question,
                'actual_xp'     => 0,
                'prize_id'      => null
            ]);

            return StartQuizResource::make($quiz, $questions)->additional(['success' => true]);
        }
        catch(\Exception $e){
            return ErrorResource::make(['error_code' => $e->getCode(), 'message' => $e->getMessage()]);
        }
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
