<?php

use App\Http\Controllers\API\Notifications\ListNotificationsController;
use Illuminate\Support\Facades\Route;


Route::get('/', [ListNotificationsController::class, 'userNotifications']);
Route::post('/read', []);
