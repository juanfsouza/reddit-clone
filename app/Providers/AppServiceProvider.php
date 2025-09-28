<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * 
     * Aqui registramos nossos Services no container de dependências do Laravel
     * Isso permite injeção de dependência automática nos Controllers
     */
    public function register(): void
    {
        // Registra o SubredditService no container
        $this->app->singleton(\App\Features\Subreddit\SubredditService::class);
        
        // Se tivéssemos outros services, registraríamos aqui também
        // $this->app->singleton(\App\Services\PostService::class);
        // $this->app->singleton(\App\Services\CommentService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
