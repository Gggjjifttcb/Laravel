<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// Jadikan halaman utama = daftar berita
Route::get('/', function () {
    return redirect()->route('posts.index');
});

// CRUD Post
Route::resource('posts', PostController::class);
Route::get('posts/{post}', [PostController::class, 'show'])->name('posts.show');
