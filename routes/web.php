<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SubredditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    $posts = \App\Models\Post::with(['user', 'subreddit', 'votes'])
        ->approved()
        ->orderBy('is_pinned', 'desc')
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    
    // Estatísticas para os cards
    $stats = [
        'users_count' => \App\Models\User::count(),
        'posts_count' => \App\Models\Post::count(),
        'comments_count' => \App\Models\Comment::count(),
    ];
    
    return view('subreddits.index', compact('posts', 'stats'));
})->name('home');

// Rotas de autenticação
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
});

Route::resource('subreddits', SubredditController::class);

// Post routes - protegidas por autenticação
Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    
    // Comment routes
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

// Post routes - públicas
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Vote routes - protegidas por autenticação
Route::middleware('auth')->group(function () {
    Route::post('/posts/{post}/vote', function (\App\Models\Post $post, \Illuminate\Http\Request $request) {
        $user = Auth::user();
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
});
