<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Reddit Clone') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a href="{{ route('home') }}" class="flex items-center">
                            <div class="w-8 h-8 bg-reddit-orange rounded-full flex items-center justify-center">
                                <span class="text-white font-bold text-sm">R</span>
                            </div>
                            <span class="ml-2 text-xl font-bold text-gray-900">Reddit Clone</span>
                        </a>
                    </div>
                    
                    <!-- Search -->
                    <div class="hidden md:block ml-10">
                        <div class="relative">
                            <input type="text" placeholder="Search communities and posts" 
                                   class="w-96 pl-10 pr-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:border-reddit-blue">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right side -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('subreddits.create') }}" 
                       class="bg-reddit-blue text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-blue-600 transition-colors">
                        Create Community
                    </a>
                    <a href="{{ route('posts.create') }}" 
                       class="bg-reddit-orange text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-orange-600 transition-colors">
                        Create Post
                    </a>
                    
                    <!-- Auth buttons -->
                    @auth
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-700">{{ Auth::user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-gray-500 hover:text-gray-700">Logout</button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-reddit-blue hover:text-blue-600 font-medium">Log In</a>
                        <a href="{{ route('register') }}" class="bg-reddit-blue text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-blue-600 transition-colors">Sign Up</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="text-center text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} Reddit Clone. Built with Laravel & FilamentPHP.</p>
            </div>
        </div>
    </footer>
</body>
</html>
