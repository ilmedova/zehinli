<?php

use App\Http\Controllers\API\Billing\DetailController;
use App\Http\Controllers\API\Billing\GenerateController;
use App\Http\Controllers\API\Billing\PayController;
use App\Http\Controllers\API\Billing\PaymentController;
use Illuminate\Support\Facades\Route;


Route::post('/generate', [GenerateController::class, 'generate']);
Route::post('/register-payment', [PayController::class, 'pay']);
Route::post('/complete-payment', [PaymentController::class, 'completePayment'])->name('complete-payment');
Route::get('/detail', [DetailController::class, 'detail']);
