<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;

Route::prefix('auth')->middleware('api')->controller(AuthController::class)->group(function () {
	Route::post('login', 'login');
	Route::post('user', 'user');
	Route::post('logout', 'logout');
	Route::post('refresh', 'refresh');
	Route::post('register', 'register');
});

Route::apiResource('products', ProductController::class);
Route::get('/user/products', [ProductController::class, 'userProducts']);