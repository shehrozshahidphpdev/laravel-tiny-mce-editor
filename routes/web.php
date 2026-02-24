<?php

use App\Http\Controllers\EditorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('post/create', [PostController::class, 'create'])
    ->name('post.create');


Route::get('post/{slug}', [PostController::class, 'show'])
    ->name('post.show');


Route::post('post/store', [PostController::class, 'store'])
    ->name('post.store');

Route::post('/editor/upload-image', [EditorController::class, 'upload']);
