<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'welcome'])->name('welcome');
Route::get('/posts/create', [PostController::class, 'create'])->name('create');
Route::get('/posts/index', [PostController::class, 'index'])->name('index');
Route::post('/posts/saved', [PostController::class, 'saved'])->name('saved');
