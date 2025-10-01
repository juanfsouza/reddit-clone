<aside class="sidebar w-64 flex-shrink-0 h-full">
    <div class="p-6 h-full">
        <!-- Logo -->
        <div class="flex items-center gap-3 mb-8">
            <div class="w-8 h-8 bg-accent-purple rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-primary">3Pontos</h1>
                <p class="text-sm text-secondary">Community</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="space-y-2">
            <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Home
            </a>
        </nav>

        <!-- Communities Section -->
        <div class="mt-8">
            <h3 class="text-sm font-semibold text-secondary mb-4">Minhas comunidades</h3>
            <div class="space-y-1">
                @forelse($popularSubreddits ?? [] as $subreddit)
                    <a href="{{ route('subreddits.show', $subreddit->slug) }}" 
                       class="community-item {{ request()->route('subreddit')?->id === $subreddit->id ? 'active' : '' }}">
                        <div class="flex items-center gap-3">
                            <span class="text-lg">{{ $subreddit->icon ?? '📁' }}</span>
                            <span class="text-sm">{{ $subreddit->name }}</span>
                        </div>
                        <span class="community-badge px-2">+{{ $subreddit->subscribers_count }}</span>
                    </a>
                @empty
                    <p class="text-sm text-secondary">Nenhuma comunidade encontrada</p>
                @endforelse
            </div>
        </div>
    </div>
</aside>
