@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="stat-card blue">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-secondary mb-2">Quantidade de usuários</p>
                    <p class="text-3xl font-bold text-primary">10,000</p>
                </div>
                <div class="w-12 h-12 bg-accent-blue rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card green">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-secondary mb-2">Quantidade de posts</p>
                    <p class="text-3xl font-bold text-primary">10,000</p>
                </div>
                <div class="w-12 h-12 bg-accent-green rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card purple">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-secondary mb-2">Quantidade de replies</p>
                    <p class="text-3xl font-bold text-primary">10,000</p>
                </div>
                <div class="w-12 h-12 bg-accent-purple rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Posts Section -->
    <div class="p-5 rounded-lg bg-secondary border-card">
        <h2 class="text-xl font-bold text-primary mb-6">Veja os últimos posts das comunidades que você segue</h2>
        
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