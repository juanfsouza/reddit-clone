<?php

namespace App\View\Composers;

use App\Models\Subreddit;
use Illuminate\View\View;

class SubredditComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        // Pegar as comunidades mais populares para mostrar na sidebar
        $popularSubreddits = Subreddit::orderBy('subscribers_count', 'desc')
            ->limit(6)
            ->get();
            
        $view->with('popularSubreddits', $popularSubreddits);
    }
}
