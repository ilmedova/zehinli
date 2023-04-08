<?php

namespace App\Http\Controllers\API\Game\ClassicQuize;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\ClassicQuestionArrayItemResource;
use App\Http\Resources\API\Game\Quiz\StartQuizResource;
use Domain\Questions\Models\Question;
use Illuminate\Http\Request;

class ClassicTestController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/game/classic-test-generate",
     *     summary="Get classic test questions",
     *     tags = {"HomePage - Game"},
     *      security={
     *          {"bearerAuth": {}}
     *      },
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
    public function start_quize($id){

        $questions_with_variants = Question::with(['variants' => function($q){
            $q->inRandomOrder()->get();
        }])->where('category_id', $id)->inRandomOrder()->take(10)->get()->toArray();
        return $questions_with_variants;

        return ClassicQuestionArrayItemResource::collection($questions_with_variants)->additional(['success' => true]);
    }
}
