@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Community Banner -->
    <div class="relative h-48 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg mb-6 overflow-hidden">
        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center text-white">
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-4xl mb-4 mx-auto">
                    {{ $subreddit->icon ?? '🤓' }}
                </div>
                <h1 class="text-3xl font-bold">r/{{ $subreddit->name }}</h1>
            </div>
        </div>
    </div>

    <!-- Community Info -->
    <div class="rounded-lg p-6 mb-6">
        <div class="flex items-start justify-between">
            <div class="flex items-center">
                <div class="w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mr-4" 
                     style="background-color: {{ $subreddit->color }}">
                    {{ $subreddit->icon ?? substr($subreddit->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-primary">r/{{ $subreddit->name }}</h2>
                    <p class="text-secondary">{{ $subreddit->description ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In porttitor pretium...' }}</p>
                    <div class="flex items-center gap-4 mt-2 text-sm text-secondary">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                            </svg>
                            {{ number_format($subreddit->subscribers_count) }} membros
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            Criado em {{ $subreddit->created_at->format('M Y') }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex gap-3">
                <button class="btn btn-primary">Entrou</button>
                @auth
                    <a href="{{ route('posts.create', ['subreddit' => $subreddit->id]) }}" class="btn btn-primary flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Postar
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Criar post
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Posts Section -->
    <div>
        <h3 class="text-xl font-bold text-primary mb-6">Veja todos os posts da comunidade</h3>
        
        <div class="space-y-4">
            @forelse($posts as $post)
                <x-post-card :post="$post" :show-subreddit="false" />
            @empty
                <div class="text-center py-12">
                    <div class="text-muted mb-4">
                        <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="text-lg font-medium text-primary mb-2">Nenhum post encontrado</h3>
                        <p class="text-secondary">Seja o primeiro a criar um post nesta comunidade!</p>
                    </div>
                    @auth
                        <a href="{{ route('posts.create', ['subreddit' => $subreddit->id]) }}" class="btn btn-primary flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Criar Primeiro Post
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Entrar para Criar Post
                        </a>
                    @endauth
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
