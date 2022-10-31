<?php

use App\Http\Controllers\API\Billing\GenerateController;
use App\Http\Controllers\API\Billing\PayController;
use Illuminate\Support\Facades\Route;


Route::post('/generate', [GenerateController::class, 'generate']);
Route::post('/register-payment', [PayController::class, 'pay']);
