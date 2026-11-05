<?php

use App\Http\Controllers\Api\V1\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;

Route::apiResource('books', BookController::class)
    ->only(['index', 'show']);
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



