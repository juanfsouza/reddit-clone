@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex gap-8">
        <div class="flex-1 max-w-2xl">
            <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-white text-xl font-bold mr-4" 
                         style="background-color: {{ $subreddit->color }}">
                        {{ $subreddit->icon ?? substr($subreddit->name, 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">r/{{ $subreddit->name }}</h1>
                        <p class="text-gray-600">{{ $subreddit->subscribers_count }} subscribers</p>
                    </div>
                </div>
                @if($subreddit->description)
                    <p class="text-gray-700">{{ $subreddit->description }}</p>
                @endif
            </div>

            <div class="space-y-4">
                @forelse($posts as $post)
                    <x-post-card :post="$post" :show-subreddit="false" />
                @empty
                    <div class="text-center py-12">
                        <p class="text-gray-500">Nenhum post encontrado neste subreddit.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="w-80">
            <div class="reddit-card p-4">
                <h3 class="font-semibold text-gray-900 mb-4">About r/{{ $subreddit->name }}</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Members</span>
                        <span class="font-medium">{{ number_format($subreddit->subscribers_count) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Created</span>
                        <span class="font-medium">{{ $subreddit->created_at->format('M j, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
