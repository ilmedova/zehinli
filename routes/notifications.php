<?php

use App\Http\Controllers\API\Notifications\ListNotificationsController;
use App\Http\Controllers\API\Notifications\ReadNotificationController;
use Illuminate\Support\Facades\Route;


Route::get('/', [ListNotificationsController::class, 'userNotifications']);
Route::post('/read/{id}', [ReadNotificationController::class, 'read']);
