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
                <!-- Sample Post 1 -->
                <div class="reddit-card p-4">
                    <div class="flex">
                        <!-- Vote section -->
                        <div class="flex flex-col items-center mr-4">
                            <button class="reddit-upvote p-1">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                            <span class="text-sm font-medium text-gray-700 my-1">42</span>
                            <button class="reddit-downvote p-1">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Post content -->
                        <div class="flex-1">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span class="font-medium">r/laravel</span>
                                <span class="mx-1">•</span>
                                <span>Posted by u/developer</span>
                                <span class="mx-1">•</span>
                                <span>2 hours ago</span>
                            </div>
                            
                            <h2 class="text-lg font-semibold text-gray-900 mb-2 hover:text-reddit-blue cursor-pointer">
                                Welcome to our Reddit Clone built with Laravel!
                            </h2>
                            
                            <p class="text-gray-700 mb-4">
                                This is a demonstration of a Reddit-like social platform built with Laravel 12, FilamentPHP 4, and TailwindCSS. 
                                Features include communities (subreddits), posts, comments, and voting system.
                            </p>

                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <button class="flex items-center space-x-1 hover:text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <span>15 comments</span>
                                </button>
                                <button class="flex items-center space-x-1 hover:text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"/>
                                    </svg>
                                    <span>Share</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sample Post 2 -->
                <div class="reddit-card p-4">
                    <div class="flex">
                        <!-- Vote section -->
                        <div class="flex flex-col items-center mr-4">
                            <button class="reddit-upvote p-1">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                            <span class="text-sm font-medium text-gray-700 my-1">128</span>
                            <button class="reddit-downvote p-1">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Post content -->
                        <div class="flex-1">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span class="font-medium">r/programming</span>
                                <span class="mx-1">•</span>
                                <span>Posted by u/coder123</span>
                                <span class="mx-1">•</span>
                                <span>5 hours ago</span>
                            </div>
                            
                            <h2 class="text-lg font-semibold text-gray-900 mb-2 hover:text-reddit-blue cursor-pointer">
                                FilamentPHP 4 Admin Panel Integration
                            </h2>
                            
                            <p class="text-gray-700 mb-4">
                                Check out the admin panel at /admin - it includes full CRUD operations for managing subreddits, posts, comments, and votes.
                                The admin interface is built with FilamentPHP 4 and provides a beautiful management interface.
                            </p>

                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <button class="flex items-center space-x-1 hover:text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03 8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <span>32 comments</span>
                                </button>
                                <button class="flex items-center space-x-1 hover:text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"/>
                                    </svg>
                                    <span>Share</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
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
