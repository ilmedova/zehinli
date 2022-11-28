<?php

namespace App\Http\Controllers\API\Game\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\HomeResource;
use App\Http\Resources\ErrorResource;
use Domain\Challenges\Models\Challenge;
use Domain\Prizes\Models\Prize;
use Domain\Quizes\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

class MainScreenController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/game/index",
     *     summary="Get homepage data",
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
     *   @OA\Parameter(
     *         description="Version",
     *         in="header",
     *         name="X-Version",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         @OA\Examples(example="1.1.5", value="1.1.5", summary="1.1.5"),
     *    ),
     * )
    */
    public function index(){
        try{
            $quizzes     = Quiz::where('status', 1)->where('main_screen', 1)->take(5)->get();
            $challenges  = Challenge::where('status', 1)->where('main_screen', 1)->take(5)->get();
            $prizes      = Prize::where('main_screen', 1)->take(5)->get();

            return HomeResource::make($quizzes, $challenges, $prizes);
        }
        catch(\Exception $e){
            return ErrorResource::make(['error_code' => $e->getCode(), 'message' => $e->getMessage()]);
        }
    }
}
