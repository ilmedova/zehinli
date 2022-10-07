<?php

namespace App\Http\Controllers\API\Game\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Game\HomeResource;
use Domain\Challenges\Models\Challenge;
use Domain\Prizes\Models\Prize;
use Domain\Quizes\Models\Quiz;
use Illuminate\Http\Request;

class MainScreenController extends Controller
{
    public function index(){
        $quizzes     = Quiz::where('status', 1)->where('main_screen', 1)->take(5)->get();
        $challenges = Challenge::where('status', 1)->where('main_screen', 1)->take(5)->get();
        $prizes     = Prize::where('main_screen', 1)->take(5)->get();

        return HomeResource::make($quizzes, $challenges, $prizes);
    }
}
