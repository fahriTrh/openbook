<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index']);

Route::get('/books', [BookController::class, 'index'])->name('books.index');

Route::get('/detail', function () {
    return view('detail');
});

// authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');
    Route::get('/auth/redirect', [App\Http\Controllers\GoogleController::class, 'redirectToGoogle']);
    Route::get('/auth/google/callback', [App\Http\Controllers\GoogleController::class, 'handleGoogleCallback']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/')->with('success', 'Anda telah logout.');
    });

    Route::get('/upload', [BookController::class, 'create'])->name('books.create');
    Route::post('/upload', [BookController::class, 'store'])->name('books.store');
    Route::get('/my-books', [BookController::class, 'myBooks'])->name('books.my-books');
    Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::get('/books/{slug}', [BookController::class, 'show'])->name('books.show');
    Route::get('/books/{slug}/download', [BookController::class, 'download'])->name('books.download');
    Route::get('/books/{slug}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{slug}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{slug}', [BookController::class, 'destroy'])->name('books.destroy');

    // public profile
    Route::get('/profile/{username}', [ProfileController::class, 'show'])->name('profile.show');
    
});