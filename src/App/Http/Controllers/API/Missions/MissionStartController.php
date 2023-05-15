<?php

namespace App\Http\Controllers\API\Missions;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ErrorResource;
use App\Http\Resources\API\Missions\StartMissionResource;
use Domain\Bonuses\Models\CategoryEvent;
use Domain\Missions\Models\UserMission;
use Domain\Questions\Models\Question;
use Domain\Missions\Models\UserMissionQuestion;
use App\Achievements\MissiaAchievement;

class MissionStartController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/missions/start",
     *     summary="Start mission quize",
     *     tags = {"Missions"},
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
     *                 example={"category_event_id": 4}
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

        $user = $request->user();
        $mission = CategoryEvent::find($request->category_event_id);
        $count = UserMission::where('user_id', $user->id)->where('category_event_id',$request->category_event_id)->where('passed', true)->count();


        if($count>0) {
            $error['error_code'] = 500;
            $error['message'] = 'ALREADY_PASSED_CHOOSE_ANOTHER_CATEGORY';
            return ErrorResource::make($error);
        }

        $questions = $this->generate_questions($mission);
        if(count($questions) < 10){
            $error['error_code'] = 500;
            $error['message'] = 'not enoguh questions were generated';
            return ErrorResource::make($error);
        }


        $user_mission = UserMission::create([
            'wrong_count'   => 0,
            'right_count'   => 0,
            'user_id'       => $user->id,
            'has_started'   => true,
            'category_event_id'   => $request->category_event_id,
        ]);

        foreach($questions as $question){
            UserMissionQuestion::create([
                'user_id'           => $user->id,
                'question_id'       => $question['id'],
                'is_correct_answer' => false,
                'user_mission_id'   => $user_mission->id
            ]);
        }

        //$user = $request->user();
        //$user->unlock(new MissiaAchievement());
        //$achievements = $user->achievements;
        //return $achievements[0]->name;
        return StartMissionResource::make($mission, $questions)->additional(['success' => true]);

    }

    public function generate_questions($mission){

        $indexes_1 = Question::where('category_id', $mission->category_id)->with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 1)->userHasNotAnswered()->inRandomOrder()->take(2)->get()->toArray();

        $indexes_2 = Question::where('category_id', $mission->category_id)->with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 2)->userHasNotAnswered()->inRandomOrder()->take(2)->get()->toArray();

        $indexes_3 = Question::where('category_id', $mission->category_id)->with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 3)->userHasNotAnswered()->inRandomOrder()->take(2)->get()->toArray();

        $indexes_4 = Question::where('category_id', $mission->category_id)->with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 4)->userHasNotAnswered()->inRandomOrder()->take(2)->get()->toArray();

        $indexes_5 = Question::where('category_id', $mission->category_id)->with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('index', 5)->userHasNotAnswered()->inRandomOrder()->take(2)->get()->toArray();

        $questions = array_merge($indexes_1, $indexes_2, $indexes_3, $indexes_4, $indexes_5);
        $count = count($questions);
        if($count < 10){

            $needed_questions = 10 - $count;

            $questions_ids = array_map(function($question) {
                return $question['id'];
            }, $questions);

            $new_questions = Question::where('category_id', $mission->category_id)->with(['variants' => function($q){
                $q->inRandomOrder()->get();
            }])->whereNotIn('id', $questions_ids)->userHasNotAnswered()->inRandomOrder()->take($needed_questions)->get()->toArray();

            $questions = array_merge($questions, $new_questions);
        }

        return $questions;
    }
}
