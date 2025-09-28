{{--
    Componente para exibir um card de post no estilo Reddit
    
    Props:
    - post: Model do Post a ser exibido
    - showSubreddit: boolean para mostrar/ocultar nome do subreddit (default: true)
    
    Por que usar Components?
    - Reutilização de código
    - Manutenção mais fácil
    - Código mais limpo nas views
    - Facilita testes
--}}
@props(['post', 'showSubreddit' => true])

<div class="reddit-card p-4 mb-4">
    <div class="flex">
        {{-- Seção de votos --}}
        <div class="flex flex-col items-center mr-4">
            {{-- Botão de upvote --}}
            <button class="reddit-upvote p-1" 
                    data-post-id="{{ $post->id }}"
                    data-action="upvote"
                    title="Upvote">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
            </button>
            
            {{-- Score do post --}}
            <span class="text-sm font-medium text-gray-700 my-1">
                {{ $post->score }}
            </span>
            
            {{-- Botão de downvote --}}
            <button class="reddit-downvote p-1" 
                    data-post-id="{{ $post->id }}"
                    data-action="downvote"
                    title="Downvote">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>

        {{-- Conteúdo do post --}}
        <div class="flex-1">
            {{-- Informações do post (subreddit, autor, tempo) --}}
            <div class="flex items-center text-sm text-gray-500 mb-2">
                @if($showSubreddit)
                    <span class="font-medium text-reddit-blue">r/{{ $post->subreddit->name }}</span>
                    <span class="mx-1">•</span>
                @endif
                <span>Posted by u/{{ $post->user->name }}</span>
                <span class="mx-1">•</span>
                <span>{{ $post->time_ago }}</span>
                
                {{-- Indicador de post fixado --}}
                @if($post->is_pinned)
                    <span class="mx-1 text-reddit-orange font-medium">📌 Pinned</span>
                @endif
            </div>
            
            {{-- Título do post --}}
            <h2 class="text-lg font-semibold text-gray-900 mb-2 hover:text-reddit-blue cursor-pointer">
                <a href="{{ route('posts.show', $post) }}" class="hover:underline">
                    {{ $post->title }}
                </a>
            </h2>
            
            {{-- Conteúdo do post (se for texto) --}}
            @if($post->content)
                <div class="text-gray-700 mb-4">
                    {{ Str::limit($post->content, 200) }}
                </div>
            @endif
            
            {{-- Imagem do post (se for tipo image) --}}
            @if($post->type === 'image' && $post->image)
                <div class="mb-4">
                    <img src="{{ Storage::url($post->image) }}" 
                         alt="{{ $post->title }}"
                         class="max-w-full h-auto rounded-lg">
                </div>
            @endif
            
            {{-- Link do post (se for tipo link) --}}
            @if($post->type === 'link' && $post->url)
                <div class="mb-4">
                    <a href="{{ $post->url }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="text-reddit-blue hover:underline">
                        🔗 {{ $post->url }}
                    </a>
                </div>
            @endif

            {{-- Ações do post (comentários, compartilhar) --}}
            <div class="flex items-center space-x-4 text-sm text-gray-500">
                {{-- Comentários --}}
                <button class="flex items-center space-x-1 hover:text-gray-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span>{{ $post->comments_count }} comments</span>
                </button>
                
                {{-- Compartilhar --}}
                <button class="flex items-center space-x-1 hover:text-gray-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"/>
                    </svg>
                    <span>Share</span>
                </button>
                
                {{-- Salvar (favoritar) --}}
                <button class="flex items-center space-x-1 hover:text-gray-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                    <span>Save</span>
                </button>
            </div>
        </div>
    </div>
</div>