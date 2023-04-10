<?php

namespace App\Http\Controllers\API\Game\ClassicQuize;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\ClassicQuize\ClassicQuestionArrayItemResource;
use Domain\Questions\Models\Question;
use Domain\Questions\Models\Variant;
use Domain\Users\Models\UserQuestion;
use Illuminate\Http\Request;

class ClassicTestController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/game/classic-test-start",
     *     summary="Get classic test questions by category_id and start test",
     *     tags = {"HomePage - Game"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
     *      @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="category_id",
     *                     type="integer"
     *                 ),
     *                 example={"category_id": 1}
     *             )
     *         )
     *     ),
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
    public function start_quize(Request $request){

        $questions_with_variants = Question::with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('category_id', $request->category_id)->inRandomOrder()->take(10)->get()->toArray();

        return ClassicQuestionArrayItemResource::collection($questions_with_variants)->additional(['success' => true]);
    }
    /**
     * @OA\Post(
     *     path="/api/game/classic-test-end",
     *     summary="End the classic test",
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
    public function end_quize(Request $request){

        $correct_answers=0;
        foreach($request->answers as $answer){
            $selected_variant = Variant::where('id', $answer['variant_id'])->where('question_id', $answer['question_id'])->first();
            if($selected_variant != null && $selected_variant->is_correct == 1){
                $correct_answers++;
            }
        }
        $data['wrong_answers'] = 10 - $correct_answers;
        $data['correct_answers'] = $correct_answers;

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
