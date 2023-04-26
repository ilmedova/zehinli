<?php

namespace App\Http\Controllers\API\Specialists;

use App\Http\Controllers\Controller;
use Domain\Questions\Models\Question;
use Domain\Specialists\Models\UserSpecialist;
use Domain\Specialists\Models\UserSpecialistQuestion;
use Illuminate\Http\Request;
use App\Http\Resources\ErrorResource;
use App\Http\Resources\API\Game\Quiz\StartQuizResource;
use App\Http\Resources\API\Game\QuestionArrayItemResource;
use App\Http\Resources\API\Specialists\StartSpecialistResource;

class SpecialistStartController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/specialists/start",
     *     summary="Start specialist quize",
     *     tags = {"Specialistis"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     * @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="category_event_id",
     *                     type="integer"
     *                 ),
     *                 example={"category_event_id": 1}
     *             )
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
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *         )
     *     ),
     * )
     */
    public function start(Request $request){

        try{

            $user = $request->user()->id;
            $count = UserSpecialist::where('user_id', $user)->where('category_event_id',$request->category_event_id)->where('passed', true)->count();

            $index = $count+1;
            if($index>5) {
                $error['error_code'] = 500;
                $error['message'] = 'ALREADY_PASSED_CHOOSE_ANOTHER_CATEGORY';
                return ErrorResource::make($error);
            }

            $questions = $this->generate_questions_for_user_index($index);
            $specialist = UserSpecialist::create([
                                    'wrong_count'   => 0,
                                    'write_count'   => 0,
                                    'user_id'       => $user,
                                    'has_started'   => true,
                                    'category_event_id'   => $request->category_event_id,
                                ]);

            foreach($questions as $question){
                UserSpecialistQuestion::create([
                    'user_id'           => $user,
                    'question_id'       => $question['id'],
                    'is_correct_answer' => false,
                    'user_specialist_id'  => $specialist->id
                ]);
            }

            return StartSpecialistResource::make($specialist, $questions)->additional(['success' => true]);

        }catch(\Exception $e){
            return ErrorResource::make(['error_code' => $e->getCode(), 'message' => $e->getMessage()]);
        }
    }

    public function generate_questions_for_user_index($index){

        $questions = Question::with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', $index)->userHasNotAnsweredSpecialist()->inRandomOrder()->take(10)->get()->toArray();

        $count = count($questions);
        if($count < 10){

            $needed_questions = 10 - $count;

            $questions_ids = array_map(function($question) {
                return $question['id'];
            }, $questions);

            $new_questions = Question::with(['variants' => function($q){
                $q->inRandomOrder()->get();
            }])->whereNotIn('id', $questions_ids)->userHasNotAnsweredSpecialist()->inRandomOrder()->take($needed_questions)->get()->toArray();

            $questions = array_merge($questions, $new_questions);
        }

        return $questions;
    }
}
