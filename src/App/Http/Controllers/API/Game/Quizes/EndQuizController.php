<?php

namespace App\Http\Controllers\API\Game\Quizes;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Game\EndQuizRequest;
use App\Http\Resources\API\Game\Quiz\QuizWithStatResource;
use App\Http\Resources\ErrorResource;
use Carbon\Carbon;
use Domain\Questions\Models\Question;
use Domain\Questions\Models\Variant;
use Domain\Quizes\Models\Quiz;
use Domain\Ranks\Models\Rank;
use Domain\Users\Models\User;
use Domain\Users\Models\UserQuestion;
use Domain\Users\Models\UserQuiz;
use Illuminate\Http\Request;

class EndQuizController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/game/quiz-end",
     *     summary="End the quiz",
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
     *         @OA\Examples(example="1.1.5", value="1.1.5", summary="1.1.5"),
     *    ),
     * )
    */
    public function end(EndQuizRequest $request){
        try{
            $quiz = Quiz::find($request->quiz_id);
            $user_id = $request->user()->id;
            $user = User::find($user_id);
            $user_quiz_reference = UserQuiz::where('user_id', $request->user()->id)->where('quiz_id', $quiz->id)->first();

            if($user_quiz_reference == null){
                $e['error_code'] = 'NOT_FOUND';
                $e['message'] = 'reference not found';
                return ErrorResource::make($e);
            }

            $correct_answers = 0;
            $actual_xp = 0;
            foreach($request->answers as $answer){
                $selected_variant = Variant::where('id', $answer['variant_id'])->where('question_id', $answer['question_id'])->first();
                if($selected_variant != null && $selected_variant->is_correct == 1){
                    $user_question = UserQuestion::where('question_id', $answer['question_id'])->first();
                    $user_question->variant_id = $answer['variant_id'];
                    $user_question->is_correct_answer = true;
                    $user_question->save();
                    $correct_answers++;
                    $question = Question::find($answer['question_id']);
                    $actual_xp = $actual_xp + $question->xp;
                }elseif($selected_variant != null){
                    $user_question = UserQuestion::where('question_id', $answer['question_id'])->first();
                    $user_question->variant_id = $answer['variant_id'];
                    $user_question->save();
                }
            }
            $wrong_answers = 10 - $correct_answers;

            $startTime = Carbon::now('GMT+5');
            $endDate = Carbon::parse($user_quiz_reference->created_at, 'GMT+5');
            $diff = $startTime->diffInMilliseconds($endDate);

            $time_spent = $diff;

            $user_quiz_reference->wrong_count = $wrong_answers;
            $user_quiz_reference->right_count = $correct_answers;
            $user_quiz_reference->time_spent = $time_spent;
            $user_quiz_reference->actual_xp = $actual_xp;
            $user_quiz_reference->save();

            $user->total_xp = $user->total_xp + $actual_xp;
            $user->rank_progress = $user->rank_progress + $actual_xp;
            $rank = Rank::find($user->rank_id);
            if($user->rank_progress >= $rank->threshold){
                $next_rank = Rank::where('order', $rank->order+1)->first();
                $user->rank_id = $next_rank->id;
                $user->rank_progress = $user->rank_progress - $rank->threshold;
            }
            $user->save();

            return response()->json([
                'success' => true,
                'data' => null
            ]);
        }
        catch(\Exception $e){
            return ErrorResource::make($e);
        }
    }
}
