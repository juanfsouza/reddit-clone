<?php

namespace App\Features\Subreddit;

use App\Models\Subreddit;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use App\Features\Subreddit\Contracts\SubredditServiceInterface;

class SubredditService implements SubredditServiceInterface
{
    public function createSubreddit(array $data, User $user): Subreddit
    {
        return Subreddit::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? '#FF4500',
            'icon' => $data['icon'] ?? null,
            'user_id' => $user->id,
            'is_private' => $data['is_private'] ?? false,
            'subscribers_count' => 0,
        ]);
    }

    public function getPopularSubreddits(int $limit = 10): Collection
    {
        return Subreddit::withCount('posts')
            ->orderBy('subscribers_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
