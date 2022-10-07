<?php

use App\Http\Controllers\API\Game\Home\MainScreenController;
use Illuminate\Support\Facades\Route;


Route::get('/index', [MainScreenController::class, 'index']);
