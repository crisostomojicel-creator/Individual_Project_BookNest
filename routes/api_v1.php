<?php

use App\Http\Controllers\Api\V1\BookController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserBooksController;
use Illuminate\Support\Facades\Route;

// Book routes
Route::apiResource('books', BookController::class)
    ->only(['index', 'show', 'store', 'destroy']);

// PUT route for replacing a book
Route::put('books/{book}', [BookController::class, 'replace']);

// Books belonging to one user
Route::apiResource('users.books', UserBooksController::class)
    ->only(['index']);

Route::prefix('auth')->controller(AuthController::class)->group(function () {

    // Public routes
    Route::post('/register', 'register');
    Route::post('/login', 'login');

    // Protected routes
    Route::middleware('auth:api')->group(function () {
        Route::get('/me', 'me');
        Route::post('/refresh', 'refresh');
        Route::post('/logout', 'logout');
    });
});

// Author routes
Route::apiResource('authors', AuthorsController::class)
    ->only(['index', 'show']);