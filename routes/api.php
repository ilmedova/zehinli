<?php

use App\Http\Controllers\API\Onboarding\Quotes\RandomQuoteController;
use App\Http\Controllers\API\Support\PostController;
use App\Http\Controllers\API\Additinal\FaqController;
use App\Http\Controllers\API\Additinal\AdvertisementController;
use App\Http\Controllers\API\Account\CityController;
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
Route::get('/faqs', [FaqController::class, 'faqs']);
Route::get('/cities', [CityController::class, 'index']);
Route::get('/advertisements', [AdvertisementController::class, 'index']);
