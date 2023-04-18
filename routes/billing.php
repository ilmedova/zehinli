<?php

use App\Http\Controllers\API\Billing\DetailController;
use App\Http\Controllers\API\Billing\GenerateController;
use App\Http\Controllers\API\Billing\GeneratePlanResource;
use App\Http\Controllers\API\Billing\GetPlansController;
use App\Http\Controllers\API\Billing\HistoryController;
use App\Http\Controllers\API\Billing\PayController;
use App\Http\Controllers\API\Billing\PaymentController;
use App\Http\Controllers\API\Billing\GiftController;
use Illuminate\Support\Facades\Route;


Route::post('/generate', [GenerateController::class, 'generate']);
Route::post('/generate-plan', GeneratePlanResource::class);
Route::post('/register-payment', [PayController::class, 'pay']);
Route::get('/list-bills', [HistoryController::class, 'history']);
Route::get('/detail', [DetailController::class, 'detail']);
Route::get('/history', [HistoryController::class, 'history']);
Route::get('/plans-list', GetPlansController::class);

Route::get('/gift-sender-list', [GiftController::class, 'sender_list']);
Route::get('/gift-receiver-list', [GiftController::class, 'receiver_list']);
Route::post('/gift-activate', [GiftController::class, 'gift_activate']);
