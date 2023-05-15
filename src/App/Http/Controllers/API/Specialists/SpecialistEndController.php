<?php

namespace App\Http\Controllers\API\Specialists;

use App\Http\Controllers\Controller;
use Domain\Specialists\Models\UserSpecialist;
use Domain\Users\Models\User;
use Domain\Questions\Models\Variant;
use Domain\Specialists\Models\UserSpecialistQuestion;
use Illuminate\Http\Request;
use App\Http\Resources\ErrorResource;

class SpecialistEndController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/specialists/end",
     *     summary="End specialist quize",
     *     tags = {"Specialistis"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     * @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="specialist_id",
     *                     type="integer"
     *                 ),
     *                 example={"specialist_id": 1}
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

        try{

            $message = '';
            $user = User::find($request->user()->id);
            $user_specialist = UserSpecialist::where('user_id', $user->id)->where('id', $request->specialist_id)->first();

            if($user_specialist == null){
                $e['error_code'] = 'NOT_FOUND';
                $e['message'] = 'reference not found';
                return ErrorResource::make($e);
            }

            $correct_answers = 0;

            foreach($request->answers as $answer){
                $selected_variant = Variant::where('id', $answer['variant_id'])->where('question_id', $answer['question_id'])->first();

                if($selected_variant != null && $selected_variant->is_correct == 1){

                    $user_specialist_question = UserSpecialistQuestion::where('user_id', $user->id)->where('question_id', $answer['question_id'])->first();
                    $user_specialist_question->variant_id = $answer['variant_id'];
                    $user_specialist_question->is_correct = true;
                    $user_specialist_question->save();
                    $correct_answers++;

                }else{

                    $user_specialist_question = UserSpecialistQuestion::where('user_id', $user->id)->where('question_id', $answer['question_id'])->first();
                    $user_specialist_question->variant_id = $answer['variant_id'];
                    $user_specialist_question->is_correct = false;
                    $user_specialist_question->save();
                }
            }
            
            $wrong_answers = 10 - $correct_answers;

            $user_specialist->wrong_count = $wrong_answers;
            $user_specialist->right_count = $correct_answers;
            $user_specialist->has_ended = true;
            if($wrong_answers>0) $user_specialist->passed = false;

            $specialist_tour = UserSpecialist::where('user_id', $user->id)->where('category_event_id',$user_specialist->category_event->id)->where('passed', true)->count();

            if($correct_answers==10 && $specialist_tour==4){

                $user_specialist->passed = true;
                $bonuses = $user_specialist->category_event->category_bonuses;
                if(count($bonuses)>0) $this->give_bonus_to_user($bonuses, $user);
                $message = 'YOU_RECEIVED_BONUS_AND_NEXT_LEVEL_OPENED';

            }elseif($correct_answers==10){

                $message = 'THIS_LEVEL_PASSED';
            }
            $user->save();
            $user_specialist->save();

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }
        catch(\Exception $e){
            return ErrorResource::make($e);
        }
    }

    public function give_bonus_to_user($bonuses, $user){

        foreach($bonuses as $bonus){
            $user[$bonus['user_bonus_type']]+=$bonus['bonus_type_value'];
        }

    }
}
