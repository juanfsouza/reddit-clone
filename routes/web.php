<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubredditController;

Route::get('/', function () {
    $posts = \App\Models\Post::with(['user', 'subreddit', 'votes'])
        ->approved()
        ->orderBy('is_pinned', 'desc')
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    
    return view('subreddits.index', compact('posts'));
})->name('home');

Route::resource('subreddits', SubredditController::class);
