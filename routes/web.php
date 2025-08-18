<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('posts.index');
});
Route::get('posts/{post}/confirm-delete', [PostController::class, 'confirmDelete'])
    ->name('posts.confirmDelete');

Route::resource('posts', PostController::class);