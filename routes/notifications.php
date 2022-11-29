<?php

use App\Http\Controllers\API\Notifications\ListNotificationsController;
use Illuminate\Routing\Route;


Route::get('/', [ListNotificationsController::class, 'userNotifications']);
Route::post('/read', []);
