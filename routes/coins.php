<?php

use App\Http\Controllers\API\Coins\CoinController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CoinController::class, 'index']);
Route::post('/generate-coin-transaction', [CoinController::class, 'generate_coin_transaction']);
