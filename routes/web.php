<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/{slug}', [NewsController::class, 'category'])->name('news.category');

Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
