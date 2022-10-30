<?php

use App\Http\Controllers\API\Billing\GenerateController;
use Illuminate\Support\Facades\Route;


Route::post('/generate', [GenerateController::class, 'generate']);
//Route::post('/generate', [GenerateController::class, 'generate']);
