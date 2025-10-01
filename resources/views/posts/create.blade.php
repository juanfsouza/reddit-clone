@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8 pb-20 lg:pb-8">
    <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-4 sm:p-6">
        <div class="mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-white">Criar novo post</h1>
            <p class="text-zinc-400 mt-2">Compartilhe algo interessante com a comunidade</p>
        </div>

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 sm:space-y-6">
            @csrf

            <!-- Título -->
            <div>
                <label for="title" class="block text-sm font-medium text-zinc-300 mb-2">
                    Título do post *
                </label>
                <input type="text" id="title" name="title" required
                    value="{{ old('title') }}"
                    class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 placeholder-zinc-500 transition-colors @error('title') border-red-500 @enderror"
                    placeholder="Digite um título interessante...">
                @error('title')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tipo de post -->
            <div>
                <label class="block text-sm font-medium text-zinc-300 mb-3">Tipo de post *</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="type" value="text" class="sr-only peer" 
                            {{ old('type', 'text') == 'text' ? 'checked' : '' }}>
                        <div class="p-4 bg-zinc-800 border-2 border-zinc-700 rounded-lg peer-checked:border-indigo-500 peer-checked:bg-indigo-500/10 transition-all hover:border-zinc-600">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-zinc-400 peer-checked:text-indigo-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <div>
                                    <div class="font-medium text-white">Texto</div>
                                    <div class="text-sm text-zinc-400">Compartilhe suas ideias</div>
                                </div>
                            </div>
                        </div>
                    </label>

                    <label class="relative cursor-pointer group">
                        <input type="radio" name="type" value="link" class="sr-only peer"
                            {{ old('type') == 'link' ? 'checked' : '' }}>
                        <div class="p-4 bg-zinc-800 border-2 border-zinc-700 rounded-lg peer-checked:border-indigo-500 peer-checked:bg-indigo-500/10 transition-all hover:border-zinc-600">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-zinc-400 peer-checked:text-indigo-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                                <div>
                                    <div class="font-medium text-white">Link</div>
                                    <div class="text-sm text-zinc-400">Compartilhe um link</div>
                                </div>
                            </div>
                        </div>
                    </label>

                    <label class="relative cursor-pointer group">
                        <input type="radio" name="type" value="image" class="sr-only peer"
                            {{ old('type') == 'image' ? 'checked' : '' }}>
                        <div class="p-4 bg-zinc-800 border-2 border-zinc-700 rounded-lg peer-checked:border-indigo-500 peer-checked:bg-indigo-500/10 transition-all hover:border-zinc-600">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-zinc-400 peer-checked:text-indigo-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <div>
                                    <div class="font-medium text-white">Imagem</div>
                                    <div class="text-sm text-zinc-400">Compartilhe uma imagem</div>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>
                @error('type')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Conteúdo do post -->
            <div id="content-field">
                <label for="content" class="block text-sm font-medium text-zinc-300 mb-2">
                    Conteúdo
                </label>
                <textarea id="content" name="content" rows="6"
                    class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 placeholder-zinc-500 transition-colors resize-none @error('content') border-red-500 @enderror"
                    placeholder="Escreva seu post aqui...">{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- URL (para posts de link) -->
            <div id="url-field" class="hidden">
                <label for="url" class="block text-sm font-medium text-zinc-300 mb-2">
                    URL do link *
                </label>
                <input type="url" id="url" name="url"
                    value="{{ old('url') }}"
                    class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 placeholder-zinc-500 transition-colors @error('url') border-red-500 @enderror"
                    placeholder="https://exemplo.com">
                @error('url')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload de imagem (para posts de imagem) -->
            <div id="image-field" class="hidden space-y-4">
                <div>
                    <label for="image" class="block text-sm font-medium text-zinc-300 mb-2">
                        Imagem
                    </label>
                    <div class="mt-1 flex justify-center px-6 py-8 border-2 border-zinc-700 border-dashed rounded-lg hover:border-zinc-600 bg-zinc-800/50 transition-colors">
                        <div class="space-y-2 text-center">
                            <svg class="mx-auto h-12 w-12 text-zinc-500" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-zinc-400 justify-center">
                                <label for="image" class="relative cursor-pointer rounded-md font-medium text-indigo-400 hover:text-indigo-300 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                    <span>Upload de arquivo</span>
                                    <input id="image" name="image" type="file" class="sr-only" accept="image/*">
                                </label>
                                <p class="pl-1">ou arraste e solte</p>
                            </div>
                            <p class="text-xs text-zinc-500">PNG, JPG, GIF até 2MB</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Descrição da imagem -->
                <div>
                    <label for="image-description" class="block text-sm font-medium text-zinc-300 mb-2">
                        Descrição (opcional)
                    </label>
                    <textarea id="image-description" name="content" rows="3"
                        class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 placeholder-zinc-500 transition-colors resize-none @error('content') border-red-500 @enderror"
                        placeholder="Adicione uma descrição para sua imagem...">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Subreddit -->
            <div>
                <label for="subreddit_id" class="block text-sm font-medium text-zinc-300 mb-2">
                    Comunidade *
                </label>
                <select id="subreddit_id" name="subreddit_id" required
                    class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('subreddit_id') border-red-500 @enderror">
                    <option value="" class="bg-zinc-800">Selecione uma comunidade</option>
                    @foreach($subreddits as $subreddit)
                        <option value="{{ $subreddit->id }}" class="bg-zinc-800"
                            {{ (old('subreddit_id', $selectedSubreddit ?? null) == $subreddit->id) ? 'selected' : '' }}>
                            {{ $subreddit->icon ?? '📁' }} {{ $subreddit->name }}
                        </option>
                    @endforeach
                </select>
                @error('subreddit_id')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botões -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 sm:gap-4 pt-6 border-t border-zinc-800">
                <a href="{{ route('home') }}" 
                    class="px-5 py-2.5 border border-zinc-700 rounded-lg text-zinc-300 hover:bg-zinc-800 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors text-center font-medium">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors font-medium">
                    Criar post
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeInputs = document.querySelectorAll('input[name="type"]');
    const contentField = document.getElementById('content-field');
    const urlField = document.getElementById('url-field');
    const imageField = document.getElementById('image-field');
    const urlInput = document.getElementById('url');
    const imageInput = document.getElementById('image');

    function toggleFields() {
        const selectedType = document.querySelector('input[name="type"]:checked').value;
        
        // Ocultar todos os campos
        contentField.classList.add('hidden');
        urlField.classList.add('hidden');
        imageField.classList.add('hidden');
        
        // Mostrar o campo relevante
        if (selectedType === 'text') {
            contentField.classList.remove('hidden');
        } else if (selectedType === 'link') {
            urlField.classList.remove('hidden');
            urlInput.required = true;
        } else if (selectedType === 'image') {
            imageField.classList.remove('hidden');
        }
    }

    typeInputs.forEach(input => {
        input.addEventListener('change', toggleFields);
    });

    // Inicializar na carga da página
    toggleFields();
});
</script>
@endsection
