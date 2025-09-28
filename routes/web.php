<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubredditController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Subreddit routes
Route::resource('subreddits', SubredditController::class);

// Post routes
Route::resource('posts', PostController::class);

// Comment routes
Route::resource('comments', CommentController::class);

// Auth routes (placeholder - will implement later)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/logout', function () {
    return redirect('/');
})->name('logout');
