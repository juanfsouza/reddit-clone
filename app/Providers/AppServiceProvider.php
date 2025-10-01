<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Registrar a interface com sua implementação
        $this->app->bind(
            \App\Features\Subreddit\Contracts\SubredditServiceInterface::class,
            \App\Features\Subreddit\SubredditService::class
        );
    }

    public function boot(): void
    {
        // Registrar View Composer para a sidebar
        view()->composer('components.sidebar', \App\View\Composers\SubredditComposer::class);
    }
}
