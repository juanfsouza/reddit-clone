@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 pb-20 lg:pb-6">
    <div class="mb-6">
        @auth
            <h1 class="text-xl sm:text-2xl font-bold text-primary">Olá, {{ Auth::user()->name }}</h1>
            <p class="text-secondary text-sm sm:text-base">Confira as estatísticas das comunidades que você segue</p>
        @else
            <h1 class="text-xl sm:text-2xl font-bold text-primary">Bem-vindo ao 3Pontos</h1>
            <p class="text-secondary text-sm sm:text-base">Faça login para criar posts e interagir com a comunidade</p>
        @endauth
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
        <!-- Card de Usuários -->
        <div class="bg-gradient-to-br from-blue-700/20 via-blue-700/5 to-black/10 border border-blue-700/30 rounded-lg p-4 sm:p-6">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-700 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs sm:text-sm text-gray-400 mb-1">Quantidade de usuários</p>
                    <p class="text-xl sm:text-3xl font-bold text-white">{{ number_format($stats['users_count']) }}</p>
                </div>
            </div>
        </div>

        <!-- Card de Posts -->
        <div class="bg-gradient-to-br from-lime-500/20 via-lime-500/5 to-black/10 border border-lime-500/30 rounded-lg p-4 sm:p-6">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-lime-500 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-black" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs sm:text-sm text-gray-400 mb-1">Quantidade de posts</p>
                    <p class="text-xl sm:text-3xl font-bold text-white">{{ number_format($stats['posts_count']) }}</p>
                </div>
            </div>
        </div>

        <!-- Card de Replies -->
        <div class="bg-gradient-to-br from-purple-700/20 via-purple-700/5 to-black/10 border border-purple-700/30 rounded-lg p-4 sm:p-6 sm:col-span-2 lg:col-span-1">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-700 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs sm:text-sm text-gray-400 mb-1">Quantidade de replies</p>
                    <p class="text-xl sm:text-3xl font-bold text-white">{{ number_format($stats['comments_count']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Posts Section -->
    <div class="p-4 sm:p-5 rounded-lg bg-secondary border-card">
        <h2 class="text-lg sm:text-xl font-bold text-primary mb-4 sm:mb-6">Veja os últimos posts das comunidades que você segue</h2>
        
        <div class="space-y-4">
            @forelse($posts ?? [] as $post)
                <x-post-card :post="$post" />
            @empty
                <div class="text-center py-12">
                    <div class="text-muted mb-4">
                        <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="text-lg font-medium text-primary mb-2">Nenhum post encontrado</h3>
                        <p class="text-secondary">Seja o primeiro a criar um post!</p>
                    </div>
                    <a href="#" class="btn btn-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Criar Primeiro Post
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection