<?php

use App\Http\Controllers\Api\V1\BookController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserBooksController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Book Routes
|--------------------------------------------------------------------------
*/

Route::apiResource('books', BookController::class)
    ->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| Protected Book Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->group(function () {
    Route::post('books', [BookController::class, 'store']);
    Route::put('books/{book}', [BookController::class, 'replace']);
    Route::patch('books/{book}', [BookController::class, 'update']);
    Route::delete('books/{book}', [BookController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Books Belonging to One User
|--------------------------------------------------------------------------
*/

Route::apiResource('users.books', UserBooksController::class)
    ->only(['index']);

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Author Routes
|--------------------------------------------------------------------------
*/

Route::apiResource('authors', AuthorsController::class)
    ->only(['index', 'show']);