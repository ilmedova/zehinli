<?php

namespace App\Http\Controllers\API\Game\Quizes;

use App\Http\Controllers\Controller;
use Domain\Questions\Models\Variant;
use Domain\Questions\Models\Question;
use Domain\Users\Models\UserQuestion;
use Domain\Quizes\Models\QuizSetting;
use Domain\Users\Models\User;
use Illuminate\Http\Request;

class QuizHintController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/game/quiz-hint-bomba",
     *     summary="Get id of removable quiz variants",
     *     tags={"Achievements don't finished yet"},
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
     *                 example={"question_id": 1}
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
    public function bomba_hint(Request $request){

        $quiz_setting = QuizSetting::first();
        $user = User::find($request->user()->id);
        if($quiz_setting && $user->bomba_count>0){

           $remove_variants_id =  Variant::where('question_id', $request->question_id)->where('is_correct', false)->inRandomOrder()->take($quiz_setting->bomba)->get('id');
           $user->bomba_count -=1;
           $user->save();
           return response()->json([
            'success' => true,
            'data' => $remove_variants_id
        ]);
        }else{
            return response()->json([
                'success' => false,
                'data' => null
            ]);
        }
    }
    /**
     * @OA\Post(
     *     path="/api/game/quiz-hint-audience-help",
     *     summary="Get variants with percents",
     *     tags={"Achievements don't finished yet"},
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
     *                 example={"question_id": 1}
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
    public function audience_help_hint(Request $request){

        $user = User::find($request->user()->id);
        if($user->audience_help_count>0){

            $total_count = UserQuestion::where('question_id', $request->question_id)->count();

            $question = Question::with('variants')->find($request->question_id);
            $data = [];
            foreach($question->variants as $variant){

                $user_choise_variant_count = UserQuestion::where('question_id', $request->question_id)->where('variant_id', $variant->id)->count();
                $item['variant_id'] = $variant->id;
                $item['counter'] = ($total_count/100) * $user_choise_variant_count;
                array_push($data, $item);
            }
            $user->audience_help_count -=1;
            $user->save();
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }else{
            return response()->json([
                'success' => false,
                'data' => null
            ]);
        }

    }


}
