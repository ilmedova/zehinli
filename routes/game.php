<?php

use App\Http\Controllers\API\Game\Home\MainScreenController;
use App\Http\Controllers\API\Game\Quizes\DetailController;
use App\Http\Controllers\API\Game\Quizes\EndQuizController;
use App\Http\Controllers\API\Game\Quizes\IndexController;
use App\Http\Controllers\API\Game\Quizes\StartController;
use Illuminate\Support\Facades\Route;


Route::get('/index', [MainScreenController::class, 'index']);
Route::get('/quiz-list', [IndexController::class, 'index']);
Route::post('/quiz-start', [StartController::class, 'start']);
Route::post('/quiz-end', [EndQuizController::class, 'end']);
Route::get('/quiz-details', [DetailController::class, 'detail']);
