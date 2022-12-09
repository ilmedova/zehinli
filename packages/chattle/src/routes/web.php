<?php

use Illuminate\Support\Facades\Route;
use Mahri\Chattle\app\Http\Controllers\ChatController;

Route::view('/chat', 'chattle::chat');
Route::post('chat', [ChatController::class, 'chat'])->name('chat');
