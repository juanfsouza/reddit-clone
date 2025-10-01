@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Post Header -->
        <div class="flex items-start gap-4 mb-4">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-accent-purple rounded-full flex items-center justify-center text-white text-sm font-semibold overflow-hidden">
                    @if($post->user->avatar)
                        <img src="{{ Storage::url($post->user->avatar) }}" alt="{{ $post->user->name }}" class="w-full h-full object-cover">
                    @else
                        {{ $post->user->avatar_initial }}
                    @endif
                </div>
            </div>
            <div class="flex-1 mt-2">
                <div class="flex items-center text-sm text-secondary mb-2">
                    <span>{{ $post->user->name }}</span>
                    <span class="mx-2">•</span>
                    <span>{{ $post->created_at->diffForHumans() }}</span>
                </div>                
                    <span class="font-medium text-sm text-blue-500">/{{ $post->subreddit->name }}</span>
            </div>

        </div>

        <h1 class="text-2xl ml-2 font-bold text-primary mb-2">{{ $post->title }}</h1>

        @if($post->type === 'image' && $post->image)
            <div class="mb-6">
                <img src="{{ Storage::url($post->image) }}" 
                     alt="{{ $post->title }}"
                     class="w-full max-w-8xl rounded-lg">
                @if($post->content)
                    <p class="mt-3 ml-2 text-sm text-zinc-400 italic">{{ $post->content }}</p>
                @endif
            </div>
        @elseif($post->content)
            <div class="text-secondary mb-6 leading-relaxed">
                {{ $post->content }}
            </div>
        @endif

        @if($post->type === 'link' && $post->url)
            <div class="mb-6">
                <a href="{{ $post->url }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 text-accent-blue hover:underline">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z" clip-rule="evenodd"/>
                    </svg>
                    {{ $post->url }}
                </a>
            </div>
        @endif

        <!-- Code Block (if post has code content) -->
        @if(str_contains($post->content, 'use ') || str_contains($post->content, 'function'))
            <div class="bg-gray-900 rounded-lg p-4 mb-6 overflow-x-auto">
                <pre class="text-sm text-gray-100"><code>{{ $post->content }}</code></pre>
            </div>
        @endif

    <!-- Comment Form -->
    @auth
    <div class="rounded-2xl mb-6 border border-card">
        <form id="comment-form" data-post-id="{{ $post->id }}">
            <div class="textarea-gradient-border">
            <textarea 
                    id="comment-content"
                    name="content"
                    class="w-full h-32 bg-transparent border-0 p-4 text-zinc-300 placeholder-zinc-600 resize-none focus:outline-none transition-all"
                placeholder="Adicionar um comentário..."
                    required
            ></textarea>
            </div>
            <div class="flex justify-end mt-4 px-4 pb-4">
                <button type="submit" class="px-6 py-2.5 btn btn-primary bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition-colors">
                    Responder
                </button>
            </div>
        </form>
    </div>
    @else
    <div class="rounded-2xl mb-6 border border-card p-6 text-center">
        <p class="text-zinc-400 mb-4">Faça login para comentar</p>
        <a href="{{ route('login') }}" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition-colors">
            Entrar
        </a>
    </div>
    @endauth

    <!-- Comments Section -->
    <div class="border border-card">
        <h3 class="text-xl font-bold text-white mb-6">Todas as respostas</h3>
        
        <div id="comments-container" class="space-y-6">
            @foreach($post->comments as $comment)
                @include('components.comment', ['comment' => $comment, 'post' => $post, 'level' => 0])
            @endforeach
        </div>
    </div>
</div>

@endsection