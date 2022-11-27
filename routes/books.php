<?php

use App\Http\Controllers\API\Books\BookController;
use App\Http\Controllers\API\Books\BooksController;
use App\Http\Controllers\API\Books\CategoriesController;
use Illuminate\Support\Facades\Route;


Route::get('/', [BooksController::class, 'books']);
Route::get('/{id}', [BookController::class, 'book']);
Route::get('/categories', [CategoriesController::class, 'categories']);
