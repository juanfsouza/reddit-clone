<header class="bg-secondary border-b border-zinc-800 px-4 sm:px-6 py-4">
    <div class="flex items-center justify-between xl:justify-end">
        <!-- Logo e título - visível apenas no mobile -->
        <div class="flex items-center gap-3 lg:hidden">
            <div class="w-8 h-8 bg-accent-purple rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-bold text-white">3Pontos</h1>
                <p class="text-xs text-gray-400">Community</p>
            </div>
        </div>
        
        <!-- Botões de ação - apenas no desktop -->
        <div class="hidden lg:flex items-center gap-2 sm:gap-4">
            <button class="btn btn-ghost">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>
            <button id="theme-toggle" class="btn btn-ghost" title="Mudar tema">
                <div class="theme-icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </div>
            </button>
            
            @auth
                <!-- User menu - apenas no desktop -->
                <div class="relative hidden lg:block">
                    <button onclick="toggleProfileDropdown()" class="w-8 h-8 bg-accent-purple rounded-full flex items-center justify-center cursor-pointer overflow-hidden flex-shrink-0">
                        @if(Auth::user()->avatar)
                            <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-sm font-semibold text-white">{{ Auth::user()->avatar_initial }}</span>
                        @endif
                    </button>
                    
                    <!-- Profile Dropdown -->
                    <div id="profile-dropdown" class="hidden absolute right-0 top-12 w-64 bg-card border border-zinc-700 rounded-lg shadow-lg z-50">
                        <div class="p-4 border-b border-zinc-700 ">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-accent-purple rounded-full flex items-center justify-center overflow-hidden">
                                    @if(Auth::user()->avatar)
                                        <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-lg font-semibold text-white">{{ Auth::user()->avatar_initial }}</span>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-white">{{ Auth::user()->name }}</p>
                                    <p class="text-sm text-zinc-400">{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="py-2">
                            <button onclick="document.getElementById('avatar-upload').click()" class="w-full px-4 py-2 text-left text-white hover:bg-zinc-700 flex items-center gap-3">
                                <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ Auth::user()->avatar ? 'Alterar foto' : 'Adicionar foto' }}
                            </button>
                            
                            @if(Auth::user()->avatar)
                            <form action="{{ route('profile.avatar.delete') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-4 py-2 text-left text-white hover:bg-zinc-700 flex items-center gap-3">
                                    <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Remover foto
                                </button>
                            </form>
                            @endif
                            
                            <div class="border-t border-zinc-700 my-2"></div>
                            
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 text-left text-red-400 hover:bg-zinc-700 flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Sair
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Hidden file input -->
                    <form id="avatar-upload-form" action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" class="hidden">
                        @csrf
                        <input type="file" id="avatar-upload" name="avatar" accept="image/*" onchange="document.getElementById('avatar-upload-form').submit()">
                    </form>
                </div>
            @else
                <!-- Login/Register buttons - apenas no desktop -->
                <div class="hidden lg:flex items-center gap-2">
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">
                        Entrar
                    </a>
                </div>
            @endauth
        </div>
        
        <!-- Menu hamburger - apenas no mobile -->
        <button onclick="toggleMobileMenu()" class="lg:hidden text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
</header>
