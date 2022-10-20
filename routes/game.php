<?php

use App\Http\Controllers\API\Game\Home\MainScreenController;
use App\Http\Controllers\API\Game\Quizes\IndexController;
use Illuminate\Support\Facades\Route;


Route::get('/index', [MainScreenController::class, 'index']);
Route::get('/quiz-list', [IndexController::class, 'index']);
