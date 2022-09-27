<?php

use App\Events\MyEvent;
use App\Events\NewEvent;
use App\Http\Controllers\Admin\LocalizationController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ChatsController;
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
Route::get('test-mail', function(){
    Mail::to('ilmedovamahri@gmail.com')->queue(new OTPMailer('hello'));
});


Route::get('/', function(){
    return view('welcome');
});
