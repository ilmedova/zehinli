<?php

use App\Http\Controllers\API\Specialists\SpecialistController;
use App\Http\Controllers\API\Specialists\SpecialistStartController;
use App\Http\Controllers\API\Specialists\SpecialistEndController;
use Illuminate\Support\Facades\Route;


Route::get('/categories', [SpecialistController::class, 'index']);
Route::post('/start', [SpecialistStartController::class, 'start']);
Route::post('/end', [SpecialistEndController::class, 'end']);
