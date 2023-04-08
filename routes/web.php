<?php

use App\Events\MyEvent;
use App\Events\NewEvent;
use App\Http\Controllers\Admin\Imports\ImportExcellController;
use App\Http\Controllers\Admin\Imports\CSVImportController;
use App\Http\Controllers\Admin\LocalizationController;
use App\Http\Controllers\API\Billing\PaymentController;
use App\Http\Controllers\API\Game\Web\LeaderboardController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ChatsController;
use App\Http\Controllers\MakeWinnersController;
use App\Mail\OTPMailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('test', [TestController::class, 'test']);
Route::get('set-lang', [LocalizationController::class, 'setLang']);
Route::view('/import-excell', 'admin.import');
Route::view('/import-csv','admin.importcsv');
Route::post('import-from-excell', ImportExcellController::class);
Route::post('import-from-csv', CSVImportController::class);
Route::get('failed-payment', [TestController::class, 'failed'])->name('failed-payment');
Route::get('/billing/complete-payment', [PaymentController::class, 'completePayment'])->name('complete-payment');
Route::get('/api/web/leaderboard', [LeaderboardController::class, 'leaderboard']);
Route::get('/api/web/leagues', [LeaguesController::class, 'leagues']);
Route::get('daily', [MakeWinnersController::class, 'dailyWinners']);
Route::get('weekly', [MakeWinnersController::class, 'weeklyWinners']);
Route::get('send-bulk', [MakeWinnersController::class, 'sendBulk']);

Route::get('/', function(){
    return view('welcome');
});
Route::get('/home', function(){
    return view('index');
});

Route::get('/rules', function(){
    return view('rules');
});
