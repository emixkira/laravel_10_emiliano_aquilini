<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReviewController;

Route::get('/', [PublicController::class, 'home'])
    ->name('home');

Route::get('/recensioni', [ReviewController::class, 'index'])
    ->name('reviews.index');

Route::get('/recensioni/crea', [ReviewController::class, 'create'])
    ->middleware('auth')
    ->name('reviews.create');

Route::post('/recensioni/salva', [ReviewController::class, 'store'])
    ->middleware('auth')
    ->name('reviews.store');