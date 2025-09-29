@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Post Header -->
    <div class="bg-card rounded-lg p-6 mb-6">
        <div class="flex items-center text-sm text-secondary mb-4">
            <div class="w-8 h-8 bg-accent-purple rounded-full flex items-center justify-center text-white text-sm font-semibold mr-3">
                {{ substr($post->user->name, 0, 1) }}
            </div>
            <span class="font-medium">@{{ $post->user->name }}</span>
            <span class="mx-2">•</span>
            <span>{{ $post->created_at->diffForHumans() }}</span>
            <span class="mx-2">•</span>
            <span class="text-accent-purple">r/{{ $post->subreddit->name }}</span>
        </div>

        <h1 class="text-2xl font-bold text-primary mb-4">{{ $post->title }}</h1>

        @if($post->content)
            <div class="text-secondary mb-6 leading-relaxed">
                {{ $post->content }}
            </div>
        @endif

        @if($post->type === 'image' && $post->image)
            <div class="mb-6">
                <img src="{{ Storage::url($post->image) }}" 
                     alt="{{ $post->title }}"
                     class="max-w-full h-auto rounded-lg">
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

        <!-- Post Actions -->
        <div class="flex items-center gap-4 text-sm text-secondary">
            <button class="flex items-center gap-1 hover:text-primary transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span>{{ $post->score }}</span>
            </button>
            <button class="flex items-center gap-1 hover:text-primary transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            </button>
            <button class="flex items-center gap-1 hover:text-primary transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"/>
                </svg>
                <span>Compartilhar</span>
            </button>
        </div>
    </div>

    <!-- Comment Form -->
    <div class="bg-card rounded-lg p-6 mb-6">
        <h3 class="text-lg font-semibold text-primary mb-4">Adicionar um comentário</h3>
        <form>
            <textarea 
                class="w-full h-32 bg-secondary border border-border-color rounded-lg p-4 text-primary placeholder-secondary resize-none focus:outline-none focus:ring-2 focus:ring-accent-purple"
                placeholder="Adicionar um comentário..."
            ></textarea>
            <div class="flex justify-end mt-4">
                <button type="submit" class="btn btn-primary">Responder</button>
            </div>
        </form>
    </div>

    <!-- Comments Section -->
    <div>
        <h3 class="text-lg font-semibold text-primary mb-6">Todas as respostas</h3>
        
        <div class="space-y-6">
            <!-- Comment 1 -->
            <div class="bg-card rounded-lg p-6">
                <div class="flex items-center text-sm text-secondary mb-3">
                    <div class="w-8 h-8 bg-accent-purple rounded-full flex items-center justify-center text-white text-sm font-semibold mr-3">
                        N
                    </div>
                    <span class="font-medium">NexTurHe4rt</span>
                    <span class="mx-2">•</span>
                    <span>Há 3 dias</span>
                    <span class="mx-2">•</span>
                    <span class="bg-accent-blue text-white px-2 py-1 rounded text-xs">Autor</span>
                </div>
                <p class="text-primary mb-4">For me, it's all about finding a real-world problem to solve. That way, I'm motivated to learn the technology and I have something to show for it.</p>
                <div class="flex items-center gap-4 text-sm text-secondary">
                    <button class="flex items-center gap-1 hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>1</span>
                    </button>
                    <button class="flex items-center gap-1 hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                    <button class="btn btn-ghost text-sm">Responder</button>
                    <button class="ml-auto">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Reply 1 -->
            <div class="bg-card rounded-lg p-6 ml-8">
                <div class="flex items-center text-sm text-secondary mb-3">
                    <div class="w-8 h-8 bg-accent-purple rounded-full flex items-center justify-center text-white text-sm font-semibold mr-3">
                        N
                    </div>
                    <span class="font-medium">NexTurHe4rt</span>
                    <span class="mx-2">•</span>
                    <span>Há 3 dias</span>
                    <span class="mx-2">•</span>
                    <span class="bg-accent-green text-white px-2 py-1 rounded text-xs">Resposta</span>
                </div>
                <p class="text-primary mb-4">I start with the basics and gradually work my way up to more complex concepts. It's important to have a solid foundation.</p>
                <div class="flex items-center gap-4 text-sm text-secondary">
                    <button class="flex items-center gap-1 hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>1</span>
                    </button>
                    <button class="flex items-center gap-1 hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                    <button class="btn btn-ghost text-sm">Responder</button>
                    <button class="ml-auto">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Reply 2 -->
            <div class="bg-card rounded-lg p-6 ml-8">
                <div class="flex items-center text-sm text-secondary mb-3">
                    <div class="w-8 h-8 bg-accent-purple rounded-full flex items-center justify-center text-white text-sm font-semibold mr-3">
                        N
                    </div>
                    <span class="font-medium">NexTurHe4rt</span>
                    <span class="mx-2">•</span>
                    <span>Há 3 dias</span>
                    <span class="mx-2">•</span>
                    <span class="bg-accent-green text-white px-2 py-1 rounded text-xs">Resposta</span>
                </div>
                <p class="text-primary mb-4">Great question! I usually start with the official documentation and then find a good tutorial. After that, I build a small project to practice.</p>
                <div class="flex items-center gap-4 text-sm text-secondary">
                    <button class="flex items-center gap-1 hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>1</span>
                    </button>
                    <button class="flex items-center gap-1 hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                    <button class="btn btn-ghost text-sm">Responder</button>
                    <button class="ml-auto">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
