<!-- Flash Messages as Meta Tags -->
@if(session('success'))
    <meta name="flash-success" content="{{ session('success') }}">
@endif

@if(session('error'))
    <meta name="flash-error" content="{{ session('error') }}">
@endif

@if(session('warning'))
    <meta name="flash-warning" content="{{ session('warning') }}">
@endif

@if(session('info'))
    <meta name="flash-info" content="{{ session('info') }}">
@endif

<!-- Notification Container -->
<div id="notification-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

<!-- Notification Template -->
<template id="notification-template">
    <div class="notification-item w-full shadow-xl rounded-lg pointer-events-auto ring-1 ring-zinc-700 overflow-hidden border border-zinc-700">
        <div class="p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="notification-icon w-6 h-6"></div>
                </div>
                <div class="ml-3 w-0 flex-1 pt-0.5">
                    <p class="text-sm font-medium text-white notification-title"></p>
                    <p class="mt-1 text-sm text-zinc-400 notification-message"></p>
                </div>
                <div class="ml-4 flex-shrink-0 flex">
                    <button class="bg-transparent rounded-md inline-flex text-zinc-400 hover:text-zinc-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 notification-close">
                        <span class="sr-only">Fechar</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="notification-progress bg-zinc-700 h-1">
            <div class="notification-progress-bar bg-indigo-500 h-1 transition-all duration-300 ease-linear"></div>
        </div>
    </div>
</template>
