<?php

use App\Http\Controllers\API\Missions\MissionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Missions\MissionStartController;
use App\Http\Controllers\API\Missions\MissionEndController;

Route::get('/', [MissionController::class, 'index']);
Route::post('/start', [MissionStartController::class, 'start']);
Route::post('/end', [MissionEndController::class, 'end']);
