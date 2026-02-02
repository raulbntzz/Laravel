<?php

use App\Http\Controllers\PostRBMController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/posts');
});

Route::get('/posts', [PostRBMController::class, 'index'])->name('posts.index');
Route::get('/posts/{id}', [PostRBMController::class, 'show'])->name('posts.show');
