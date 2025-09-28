@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex gap-8">
        <!-- Main content -->
        <div class="flex-1 max-w-2xl">
            <!-- Sort options -->
            <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                <div class="flex space-x-4">
                    <button class="text-reddit-blue font-medium border-b-2 border-reddit-blue pb-2">Hot</button>
                    <button class="text-gray-500 hover:text-gray-700 pb-2">New</button>
                    <button class="text-gray-500 hover:text-gray-700 pb-2">Top</button>
                    <button class="text-gray-500 hover:text-gray-700 pb-2">Rising</button>
                </div>
            </div>

            <!-- Posts -->
            <div class="space-y-4">
                {{-- 
                    Usando o componente post-card para exibir posts
                    Isso torna o código mais limpo e reutilizável
                --}}
                @forelse($posts ?? [] as $post)
                    <x-post-card :post="$post" />
                @empty
                    {{-- Se não houver posts, exibe posts de exemplo --}}
                    <div class="text-center py-12">
                        <div class="text-gray-500 mb-4">
                            <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhum post encontrado</h3>
                            <p class="text-gray-500">Seja o primeiro a criar um post!</p>
                        </div>
                        <a href="{{ route('posts.create') }}" 
                           class="inline-flex items-center px-4 py-2 bg-reddit-orange text-white rounded-lg hover:bg-orange-600 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Criar Primeiro Post
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Sidebar -->
        <div class="w-80">
            <!-- Popular Communities -->
            <div class="reddit-card p-4 mb-6">
                <h3 class="font-semibold text-gray-900 mb-4">Popular Communities</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-reddit-orange rounded-full flex items-center justify-center text-white text-xs font-bold">
                                L
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">r/laravel</div>
                                <div class="text-xs text-gray-500">125k members</div>
                            </div>
                        </div>
                        <button class="bg-reddit-blue text-white px-3 py-1 rounded-full text-xs font-medium hover:bg-blue-600">
                            Join
                        </button>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                P
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">r/programming</div>
                                <div class="text-xs text-gray-500">89k members</div>
                            </div>
                        </div>
                        <button class="bg-reddit-blue text-white px-3 py-1 rounded-full text-xs font-medium hover:bg-blue-600">
                            Join
                        </button>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                W
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">r/webdev</div>
                                <div class="text-xs text-gray-500">67k members</div>
                            </div>
                        </div>
                        <button class="bg-reddit-blue text-white px-3 py-1 rounded-full text-xs font-medium hover:bg-blue-600">
                            Join
                        </button>
                    </div>
                </div>
            </div>

            <!-- About -->
            <div class="reddit-card p-4">
                <h3 class="font-semibold text-gray-900 mb-4">About</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Welcome to our Reddit Clone! This is a demonstration project showcasing modern web development with Laravel, FilamentPHP, and TailwindCSS.
                </p>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Members</span>
                        <span class="font-medium">1,337</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Online</span>
                        <span class="font-medium">42</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Created</span>
                        <span class="font-medium">{{ date('M j, Y') }}</span>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <a href="/admin" class="block w-full bg-reddit-orange text-white text-center py-2 rounded-lg font-medium hover:bg-orange-600 transition-colors">
                        Admin Panel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection