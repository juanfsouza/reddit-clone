<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Subreddit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Mostra o formulário de criação de post
     */
    public function create(Request $request)
    {
        $subreddits = Subreddit::orderBy('name')->get();
        $selectedSubreddit = $request->query('subreddit');
        return view('posts.create', compact('subreddits', 'selectedSubreddit'));
    }

    /**
     * Armazena um novo post
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'subreddit_id' => 'required|exists:subreddits,id',
            'type' => 'required|in:text,link,image',
            'url' => 'nullable|url|required_if:type,link',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['title', 'content', 'subreddit_id', 'type', 'url']);
        $data['user_id'] = Auth::id();
        $data['is_approved'] = true;
        $data['votes_count'] = 0;
        $data['comments_count'] = 0;

        // Upload da imagem se fornecida
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post = Post::create($data);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post criado com sucesso!');
    }

    /**
     * Mostra um post específico
     */
    public function show(Post $post)
    {
        $post->load([
            'user', 
            'subreddit', 
            'votes', 
            'comments' => function($query) {
                $query->whereNull('parent_id')
                      ->with(['user', 'replies.user', 'votes'])
                      ->orderBy('created_at', 'desc');
            }
        ]);
        return view('posts.show', compact('post'));
    }
}
