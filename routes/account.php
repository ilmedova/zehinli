<?php

use App\Http\Controllers\API\Account\GetAccountController;
use Illuminate\Support\Facades\Route;



Route::get('/', [GetAccountController::class, 'account']);
