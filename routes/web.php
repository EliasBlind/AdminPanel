<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'content'])->name('content');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/register', [PageController::class, 'register'])->name('register');
Route::get('/admin', [PageController::class, 'admin'])->name('admin');
Route::get('/product/{id}', [PageController::class, 'product'])->name('product');
