@props(['post', 'showSubreddit' => true])

<div class="post-card">
    <div class="flex">

        {{-- Conteúdo do post --}}
        <div class="flex-1">
            {{-- Informações do post --}}
            <div class="flex items-center text-sm text-secondary mb-2">
                <div class="w-6 h-6 bg-accent-purple rounded-full flex items-center justify-center text-white text-xs font-semibold mr-2 overflow-hidden">
                    @if($post->user->avatar)
                        <img src="{{ Storage::url($post->user->avatar) }}" alt="{{ $post->user->name }}" class="w-full h-full object-cover">
                    @else
                        {{ $post->user->avatar_initial }}
                    @endif
                </div>
                @if($showSubreddit)
                    <span class="font-medium text-accent-purple">r/{{ $post->subreddit->name }}</span>
                @endif
                @if($post->is_pinned)
                    <span class="mx-1 text-accent-orange font-medium">📌 Pinned</span>
                @endif
            </div>
            
            {{-- Título do post --}}
            <h2 class="text-lg font-semibold text-primary mb-2 hover:text-accent-purple cursor-pointer transition-colors">
                <a href="{{ route('posts.show', $post) }}" class="hover:underline">
                    {{ $post->title }}
                </a>
            </h2>
            
            {{-- Conteúdo do post --}}
            @if($post->content)
                <div class="text-secondary mb-4">
                    {{ Str::limit($post->content, 200) }}
                </div>
            @endif
            
            
            {{-- Link do post --}}
            @if($post->type === 'link' && $post->url)
                <div class="mb-4">
                    <a href="{{ $post->url }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="text-accent-blue hover:underline">
                        🔗 {{ $post->url }}
                    </a>
                </div>
            @endif

            {{-- Ações do post --}}
            <div class="flex items-center space-x-4 text-sm text-secondary">
                {{-- Comentários --}}
                <button class="flex items-center space-x-1 hover:text-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span>{{ $post->comments_count }}</span>
                </button>
                
                <button class="vote-btn upvote" 
                    data-post-id="{{ $post->id }}"
                    data-action="upvote"
                    title="Upvote">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                </svg>
                </button>
                
                <span class="text-sm font-medium text-primary my-1">
                    {{ $post->score }}
                </span>
                
                <button class="vote-btn downvote" 
                        data-post-id="{{ $post->id }}"
                        data-action="downvote"
                        title="Downvote">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.737 3h4.018c.163 0 .326.02.485.06L17 4m-7 10v2a2 2 0 002 2h.095c.5 0 .905-.405.905-.905 0 .714.211 1.412.608 2.006L17 13v9m-7-10h2M17 4h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"/>
                    </svg>
                </button>
                
                {{-- Responder --}}
                <button class="btn btn-primary text-sm">
                    Responder
                </button>
            </div>
        </div>
    </div>
</div>