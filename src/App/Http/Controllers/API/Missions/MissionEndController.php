<?php

namespace App\Http\Controllers\API\Missions;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ErrorResource;
use Domain\Questions\Models\Question;
use App\Http\Resources\API\Missions\StartMissionResource;
use Domain\Bonuses\Models\CategoryEvent;
use Domain\Missions\Models\UserMission;
use Domain\Ranks\Models\Rank;
use Domain\Questions\Models\Variant;
use Domain\Users\Models\User;
use Carbon\Carbon;
use Domain\Missions\Models\UserMissionQuestion;

class MissionEndController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/missions/end",
     *     summary="End mission quize",
     *     tags = {"Missions"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     * @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="mission_id",
     *                     type="integer"
     *                 ),
     *                 example={"mission_id": 1}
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
    public function end(Request $request){

        $message = '';
        $user = User::find($request->user()->id);
        $user_mission = UserMission::where('user_id', $user->id)->where('id', $request->mission_id)->first();

        if($user_mission == null){
            $e['error_code'] = 'NOT_FOUND';
            $e['message'] = 'reference not found';
            return ErrorResource::make($e);
        }
        if($user_mission && $user_mission->has_ended){
            $e['error_code'] = 'ENDED';
            $e['message'] = 'reference ended';
            
            return ErrorResource::make($e);
        }

        $correct_answers = 0;
        $actual_xp = 0;
        foreach($request->answers as $answer){
            $selected_variant = Variant::where('id', $answer['variant_id'])->where('question_id', $answer['question_id'])->first();

            if($selected_variant != null && $selected_variant->is_correct == 1){

                $user_mission_question = UserMissionQuestion::where('user_id', $user->id)->where('question_id', $answer['question_id'])->first();
                $user_mission_question->variant_id = $answer['variant_id'];
                $user_mission_question->is_correct = true;
                $user_mission_question->bonus_type = $answer['bonus_type'];
                $user_mission_question->save();
                $correct_answers++;
                $question = Question::find($answer['question_id']);
                if($answer['bonus_type']=='rocket') {

                    if($user->rocket_count>0){
                        $actual_xp = $actual_xp + $question->xp;
                        $user->rocket = $user->rocket_count-1;
                        $user->save();
                    }

                }
                $actual_xp = $actual_xp + $question->xp;

            }else{

                $user_mission_question = UserMissionQuestion::where('user_id', $user->id)->where('question_id', $answer['question_id'])->first();
                $user_mission_question->variant_id = $answer['variant_id'];
                $user_mission_question->is_correct = false;
                $user_mission_question->save();
            }
        }
        $wrong_answers = 10 - $correct_answers;

        $user_mission->wrong_count = $wrong_answers;
        $user_mission->right_count = $correct_answers;
        $user_mission->has_ended = true;
        if($wrong_answers>0) $user_mission->passed = false;

        $startTime = Carbon::now('GMT+5');
        $endDate = Carbon::parse($user_mission->created_at, 'GMT+5');
        $diff = $startTime->diffInSeconds($endDate);

        $user_mission->time_spent = $diff; // save in second

        $event = $user_mission->category_event;
        $required_secunds = $event->pass_time*60;


        if( $correct_answers>=$event->pass_value && $required_secunds>=$diff){

            $bonuses = $user_mission->category_event->category_bonuses;
            if(count($bonuses)>0) $this->give_bonus_to_user($bonuses, $user);
            $user_mission->passed = true;
            $message = 'YOU_RECEIVED_BONUS_AND_NEXT_LEVEL_OPENED';
        }else{
            $message = 'THIS_LEVEL_FAILED';
        }

        $user->total_xp = $user->total_xp + $actual_xp;
        $user->rank_progress = $user->rank_progress + $actual_xp;
        $rank = Rank::find($user->rank_id);
        if($user->rank_progress >= $rank->threshold){
            $next_rank = Rank::where('order', $rank->order+1)->first();
            $user->rank_id = $next_rank->id;
            $user->rank_progress = $user->rank_progress - $rank->threshold;
        }

        $user->save();
        $user_mission->save();

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function give_bonus_to_user($bonuses, $user){

        foreach($bonuses as $bonus){
            $user[$bonus['user_bonus_type']]+=$bonus['bonus_type_value'];
        }

    }
}
