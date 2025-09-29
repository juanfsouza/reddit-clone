<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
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

// Post routes
Route::get('/posts/{post}', function (\App\Models\Post $post) {
    $post->load(['user', 'subreddit', 'votes', 'comments.user']);
    return view('posts.show', compact('post'));
})->name('posts.show');

// Vote routes
Route::post('/posts/{post}/vote', function (\App\Models\Post $post, \Illuminate\Http\Request $request) {
    $user = Auth::user();
    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $type = $request->input('type'); // 'upvote' or 'downvote'
    
    if (!in_array($type, ['upvote', 'downvote'])) {
        return response()->json(['error' => 'Invalid vote type'], 400);
    }

    // Remove existing vote if exists
    $post->votes()->where('user_id', $user->id)->delete();
    
    // Create new vote
    $post->votes()->create([
        'user_id' => $user->id,
        'type' => $type
    ]);

    // Update vote count
    $post->update([
        'votes_count' => $post->upvotes()->count() - $post->downvotes()->count()
    ]);

    return response()->json([
        'success' => true,
        'votes_count' => $post->votes_count,
        'user_vote' => $type
    ]);
})->name('posts.vote');

Route::post('/comments/{comment}/vote', function (\App\Models\Comment $comment, \Illuminate\Http\Request $request) {
    $user = Auth::user();
    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $type = $request->input('type');
    
    if (!in_array($type, ['upvote', 'downvote'])) {
        return response()->json(['error' => 'Invalid vote type'], 400);
    }

    // Remove existing vote if exists
    $comment->votes()->where('user_id', $user->id)->delete();
    
    // Create new vote
    $comment->votes()->create([
        'user_id' => $user->id,
        'type' => $type
    ]);

    // Update vote count
    $comment->update([
        'votes_count' => $comment->upvotes()->count() - $comment->downvotes()->count()
    ]);

    return response()->json([
        'success' => true,
        'votes_count' => $comment->votes_count,
        'user_vote' => $type
    ]);
})->name('comments.vote');
