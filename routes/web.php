<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return redirect()->route('posts.index');
// });


// Route::get('/', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/', [PostController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');

Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');


Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');







// Route::get('/', function () {
//     return redirect()->route('posts.index');
// });
Route::get('posts/{post}/confirm-delete', [PostController::class, 'confirmDelete'])
    ->name('posts.confirmDelete');

Route::resource('posts', PostController::class);


// Route::get('/posts/trashed', [PostController::class, 'trashed'])->name('posts.trashed');

// Route::post('/posts/{id}/restore', [PostController::class, 'restore'])->name('posts.restore');

// Route::delete('/posts/{id}/force-delete', [PostController::class, 'forceDelete'])->name('posts.forceDelete');



Route::get('/admin/users/emails', [PostController::class, 'listEmails'])
    ->middleware(['auth', 'admin'])
    ->name('admin.users.emails');

require __DIR__ . '/auth.php';
