<?php

namespace App\Features\Subreddit\Contracts;

use App\Models\Subreddit;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface SubredditServiceInterface
{
    /**
     * Cria um novo subreddit
     *
     * @param array $data
     * @param User $user
     * @return Subreddit
     */
    public function createSubreddit(array $data, User $user): Subreddit;

    /**
     * Retorna os subreddits mais populares
     *
     * @param int $limit
     * @return Collection
     */
    public function getPopularSubreddits(int $limit = 10): Collection;
}