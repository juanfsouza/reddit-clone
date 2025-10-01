@php
    $isAuthor = $comment->user_id === $post->user_id;
    $isReply = $comment->parent_id !== null;
    $replyLevel = $level ?? 0;
    $maxIndent = min($replyLevel, 2);
    $indentClass = $maxIndent > 0 ? 'ml-2 sm:ml-' . ($maxIndent * 4) : '';
    $paddingClass = $isReply ? 'p-3 sm:p-4' : 'p-4 sm:p-6';
    $showVerticalLine = $isReply && $replyLevel === 1; // Linha vertical apenas no primeiro nível
@endphp

<div class="relative">
    @if($showVerticalLine)
        <!-- Linha vertical para replies do primeiro nível -->
        <div class="absolute reply-line left-3 -top-10 bottom-30 w-0.5 bg-zinc-800 -mb-6"></div>
    @endif
    <div class="rounded-2xl {{ $paddingClass }} {{ $isReply ? $indentClass : 'border border-card' }}">
        <div class="flex items-start gap-2 sm:gap-3">
            <div class="relative flex-shrink-0">
                <div class="w-7 h-7 sm:w-8 sm:h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold overflow-hidden">
                    @if($comment->user->avatar)
                        <img src="{{ Storage::url($comment->user->avatar) }}" alt="{{ $comment->user->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-xs sm:text-sm">{{ $comment->user->avatar_initial }}</span>
                    @endif
                </div>
            </div>
            <div class="flex-1 min-w-0 overflow-hidden">
                <div class="flex items-center gap-1.5 sm:gap-2 mb-2 sm:mb-3 flex-wrap">
                    <span class="font-semibold text-white text-sm sm:text-base">{{ $comment->user->name }}</span>
                    <span class="text-zinc-500 text-xs sm:text-sm">{{ $comment->created_at->diffForHumans() }}</span>
                    @if($isAuthor)
                        <span class="px-2 py-0.5 bg-blue-600/20 border border-blue-700 text-blue-500 text-xs rounded-lg font-medium">Autor</span>
                    @elseif($isReply)
                        <span class="px-2 py-0.5 bg-green-600/20 border border-green-700 text-green-500 text-xs rounded-lg font-medium">Resposta</span>
                    @endif
                </div>
                <p class="text-zinc-400 leading-relaxed mb-3 sm:mb-4 text-sm sm:text-[15px]">{{ $comment->content }}</p>
                <div class="flex items-center gap-3 sm:gap-6 flex-wrap">
                    <button class="flex items-center gap-1 sm:gap-2 text-zinc-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span class="text-xs sm:text-sm font-medium">{{ $comment->replies ? $comment->replies->count() : 0 }}</span>
                    </button>
                    
                    <button class="vote-btn upvote text-zinc-400 hover:text-green-500 transition-colors" 
                            onclick="voteComment({{ $comment->id }}, 'upvote')"
                            title="Upvote">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                        </svg>
                    </button>
                    
                    <span class="text-xs sm:text-sm font-medium text-primary my-1" id="comment-votes-{{ $comment->id }}">
                        {{ $comment->votes_count }}
                    </span>
                    
                    <button class="vote-btn downvote text-zinc-400 hover:text-red-500 transition-colors" 
                            onclick="voteComment({{ $comment->id }}, 'downvote')"
                            title="Downvote">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.737 3h4.018c.163 0 .326.02.485.06L17 4m-7 10v2a2 2 0 002 2h.095c.5 0 .905-.405.905-.905 0 .714.211 1.412.608 2.006L17 13v9m-7-10h2M17 4h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"/>
                        </svg>
                    </button>
                    
                    @auth
                        <button class="text-xs sm:text-sm text-white font-medium hover:text-zinc-300 transition-colors" onclick="showReplyForm({{ $comment->id }})">
                            Responder
                        </button>
                    @endauth
                </div>
            </div>
            
            <!-- Dropdown de ações -->
            @auth
                @if($comment->user_id === Auth::id())
                    <div class="relative flex-shrink-0 ml-auto">
                        <button class="p-1.5 sm:p-2 hover:bg-zinc-800 rounded-lg transition-colors" onclick="toggleCommentDropdown({{ $comment->id }})">
                            <svg class="w-5 h-5 text-zinc-400 rotate-90" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                            </svg>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div id="comment-dropdown-{{ $comment->id }}" class="hidden absolute right-0 top-10 w-48 sm:w-52 bg-zinc-800 border border-zinc-700 rounded-lg shadow-xl z-50">
                            <div class="py-2">
                                <button class="w-full px-3 sm:px-4 py-2 text-left text-sm text-white hover:bg-zinc-900 transition-colors flex items-center gap-3">
                                    <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                    <span>Salvar</span>
                                </button>
                                <button class="w-full px-3 sm:px-4 py-2 text-left text-sm text-white hover:bg-zinc-900 transition-colors flex items-center gap-3">
                                    <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"/>
                                    </svg>
                                    <span>Compartilhar</span>
                                </button>
                                <button class="w-full px-3 sm:px-4 py-2 text-left text-sm text-white hover:bg-zinc-900 transition-colors flex items-center gap-3">
                                    <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                                    </svg>
                                    <span>Reportar</span>
                                </button>
                                <div class="border-t border-zinc-700 my-2"></div>
                                <button onclick="deleteComment({{ $comment->id }})" class="w-full px-3 sm:px-4 py-2 text-left text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors flex items-center gap-3">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <span>Excluir</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            @endauth
        </div>

        <!-- Formulário de resposta inline -->
        @auth
        <div id="reply-form-{{ $comment->id }}" class="hidden mt-3 sm:mt-4 z-50">
            <div class="rounded-xl sm:rounded-2xl border border-card bg-zinc-900 p-3 sm:p-4">
                <form onsubmit="submitReply(event, {{ $comment->id }})">
                    <textarea 
                        id="reply-content-{{ $comment->id }}"
                        name="content"
                        class="w-full h-20 sm:h-24 bg-transparent border-0 p-2 sm:p-3 text-sm sm:text-base text-zinc-300 placeholder-zinc-600 resize-none focus:outline-none transition-all"
                        placeholder="Escreva sua resposta..."
                        required
                    ></textarea>
                    <div class="flex justify-end gap-2 sm:gap-3 mt-2 sm:mt-3">
                        <button type="button" onclick="cancelReply({{ $comment->id }})" class="px-3 sm:px-4 py-1.5 sm:py-2 text-sm sm:text-base text-zinc-400 hover:text-white transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 sm:px-6 py-1.5 sm:py-2.5 text-sm sm:text-base btn btn-primary bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition-colors">
                            Responder
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endauth

        <!-- Replies dentro do mesmo card -->
        @if($comment->replies && $comment->replies->count() > 0)
            <div class="mt-4 space-y-4">
                @foreach($comment->replies as $reply)
                    @include('components.comment', ['comment' => $reply, 'post' => $post, 'level' => $level + 1])
                @endforeach
            </div>
        @endif
    </div>
</div>
