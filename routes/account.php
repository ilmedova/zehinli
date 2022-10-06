<?php

use App\Http\Controllers\API\Account\GetAccountController;
use App\Http\Controllers\API\Account\UpdateAccountController;
use Illuminate\Support\Facades\Route;


Route::get('/', [GetAccountController::class, 'account']);
Route::patch('/update', [UpdateAccountController::class, 'updateAccount']);
