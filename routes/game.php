<?php

use App\Http\Controllers\API\Game\Home\ChallengesController;
use App\Http\Controllers\API\Game\Home\LeaderboardController;
use App\Http\Controllers\API\Game\Home\LeaguesController;
use App\Http\Controllers\API\Game\Home\MainScreenController;
use App\Http\Controllers\API\Game\Home\PrizesController;
use App\Http\Controllers\API\Game\Quizes\DetailController;
use App\Http\Controllers\API\Game\Quizes\EndQuizController;
use App\Http\Controllers\API\Game\Quizes\IndexController;
use App\Http\Controllers\API\Game\Quizes\StartController;
use App\Http\Controllers\API\Game\ClassicQuize\CategoryController;
use App\Http\Controllers\API\Game\ClassicQuize\ClassicTestController;
use App\Http\Controllers\API\Game\Quizes\UserQuizeApplyController;
use App\Http\Controllers\API\Game\Quizes\QuizHintController;
use Illuminate\Support\Facades\Route;


Route::get('/index', [MainScreenController::class, 'index']);
Route::get('/quiz-list', [IndexController::class, 'index']);
Route::post('/quiz-start', [StartController::class, 'start'])->middleware(['subscription_plan']);
Route::post('/quiz-end', [EndQuizController::class, 'end']);
Route::get('/quiz-details', [DetailController::class, 'detail']);
Route::get('/list-challenges', [ChallengesController::class, 'challenges']);
Route::get('/list-prizes', [PrizesController::class, 'prizes']);
Route::get('/list-leagues', [LeaguesController::class, 'leagues']);
Route::get('/leaderboard', [LeaderboardController::class, 'leaderboard']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/classic-test-start', [ClassicTestController::class, 'start_quize']);
Route::post('/classic-test-end', [ClassicTestController::class, 'end_quize']);
Route::post('/quiz-apply', [UserQuizeApplyController::class, 'apply_to_quiz']);
Route::post('/quiz-hint-bomba', [QuizHintController::class, 'bomba_hint']);
Route::post('/quiz-hint-audience-help', [QuizHintController::class, 'audience_help_hint']);
