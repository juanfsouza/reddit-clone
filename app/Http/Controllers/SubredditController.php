<?php

namespace App\Http\Controllers;

use App\Models\Subreddit;
use App\Models\User;
use App\Features\Subreddit\SubredditService;
use App\Http\Requests\StoreSubredditRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class SubredditController extends Controller
{
    public function __construct(
        private SubredditService $subredditService
    ) {}

    public function index(): View
    {
        $subreddits = $this->subredditService->getPopularSubreddits(20);
        return view('subreddits.index', compact('subreddits'));
    }

    public function show(Subreddit $subreddit): View
    {
        $posts = $subreddit->posts()
            ->approved()
            ->with(['user', 'votes'])
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('subreddits.show', compact('subreddit', 'posts'));
    }
}