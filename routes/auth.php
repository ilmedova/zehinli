<?php

use App\Http\Controllers\API\Auth\ConfirmOTPController;
use App\Http\Controllers\API\Auth\LogoutController;
use App\Http\Controllers\API\Auth\RegisterController;
use App\Http\Controllers\API\Auth\RequestOTPController;
use Illuminate\Support\Facades\Route;


Route::post('register', [RegisterController::class, 'register']);
Route::post('request-otp', [RequestOTPController::class, 'getOTP']);
Route::post('confirm-otp', [ConfirmOTPController::class, 'confirmOTP']);
Route::post('logout', [LogoutController::class, 'logout'])->middleware('auth:sanctum');
