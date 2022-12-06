<?php

use App\Http\Controllers\API\Onboarding\Quotes\RandomQuoteController;
use App\Http\Controllers\API\Support\PostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::get('/quote/get-random', [RandomQuoteController::class, 'randomQuote']);
Route::post('/support/create', [PostController::class, 'postSupport']);
