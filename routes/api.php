<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show']);

Route::middleware('auth:api')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::apiResource('books', BookController::class)
        ->except(['index', 'show']);
    Route::apiResource('members', MemberController::class);

    Route::post('/members/{member}/borrow-book', [MemberController::class, 'borrowBook']);
    Route::patch('/members/{member}/return-book/{book}', [MemberController::class, 'returnBook']);
});
