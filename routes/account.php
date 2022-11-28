<?php

use App\Http\Controllers\API\Account\GetAccountController;
use App\Http\Controllers\API\Account\GetAchievementsController;
use App\Http\Controllers\API\Account\ListAchievementsController;
use App\Http\Controllers\API\Account\ListNotificationsController;
use App\Http\Controllers\API\Account\UpdateAccountController;
use App\Http\Controllers\API\Account\UploadAvatarController;
use Illuminate\Support\Facades\Route;


Route::get('/', [GetAccountController::class, 'account']);
Route::patch('/update', [UpdateAccountController::class, 'updateAccount']);
Route::get('/achievements', [GetAchievementsController::class, 'getAchievements']);
Route::get('/list-achievements', [ListAchievementsController::class, 'listAchievements']);
Route::post('/achievements-create', [GetAchievementsController::class, 'create']);
Route::post('/upload-avatar', [UploadAvatarController::class, 'uploadAvatar']);
Route::get('/list-notifications', [ListNotificationsController::class, 'userNotifications']);
