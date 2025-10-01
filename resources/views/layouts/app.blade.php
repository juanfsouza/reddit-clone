<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-authenticated" content="{{ Auth::check() ? 'true' : 'false' }}">

    <title>3Pontos Community</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-primary text-primary min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar Component - Hidden on mobile, visible on desktop -->
        <aside class="hidden lg:block lg:w-64 flex-shrink-0">
            @include('components.sidebar')
        </aside>

        <!-- Main Content -->
        <main class="main-content flex-1 flex flex-col w-full lg:w-auto">
            <!-- Header Component -->
            @include('components.header')

            <!-- Page Content -->
            <div class="flex-1">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Mobile Bottom Navigation -->
    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-zinc-900 border-t border-zinc-800 z-50">
        <div class="flex justify-around items-center py-2">
            <a href="{{ route('home') }}" class="flex flex-col items-center py-2 px-3 {{ request()->routeIs('home') ? 'text-blue-400' : 'text-zinc-400' }}">
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-xs">Home</span>
            </a>
            
            @auth
                <a href="{{ route('posts.create') }}" class="flex flex-col items-center py-2 px-3 {{ request()->routeIs('posts.create') ? 'text-blue-400' : 'text-zinc-400' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="text-xs">Postar</span>
                </a>
            @endauth

            @auth
                <div class="flex flex-col items-center py-2 px-3 relative">
                    <button onclick="toggleProfileDropdown()" class="w-6 h-6 bg-accent-purple rounded-full flex items-center justify-center overflow-hidden">
                        @if(Auth::user()->avatar)
                            <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-xs font-semibold text-white">{{ Auth::user()->avatar_initial }}</span>
                        @endif
                    </button>
                    <span class="text-xs mt-1">Perfil</span>
                </div>
            @else
                <a href="{{ route('login') }}" class="flex flex-col items-center py-2 px-3 text-zinc-400">
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    <span class="text-xs">Entrar</span>
                </a>
            @endauth
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden" onclick="toggleMobileMenu()">
        <div class="fixed right-0 top-0 h-full w-80 bg-zinc-900 border-l border-zinc-800" onclick="event.stopPropagation()">
            <div class="p-6">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-3">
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
                    <button onclick="toggleMobileMenu()" class="text-zinc-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="space-y-2 mb-8">
                    <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Home
                    </a>
                </nav>

                <!-- Communities Section -->
                <div>
                    <h3 class="text-sm font-semibold text-secondary mb-4">Minhas comunidades</h3>
                    <div class="space-y-1">
                        @forelse($popularSubreddits ?? [] as $subreddit)
                            <a href="{{ route('subreddits.show', $subreddit->slug) }}" 
                               class="community-item {{ request()->route('subreddit')?->id === $subreddit->id ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                    <span class="text-lg">{{ $subreddit->icon ?? '📁' }}</span>
                                    <span>{{ $subreddit->name }}</span>
                            </div>
                                <span class="community-badge">+{{ $subreddit->subscribers_count }}</span>
                            </a>
                        @empty
                            <p class="text-sm text-secondary">Nenhuma comunidade encontrada</p>
                        @endforelse
                    </div>
                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
    <!-- Notification System -->
    @include('components.notification')

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>
</html>