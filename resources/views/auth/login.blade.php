@extends('layouts.auth')

@section('title', 'Login')
@section('heading', 'Bem-vindo de volta!')
@section('subheading', 'Entre com suas credenciais para continuar')

@section('content')
<form class="space-y-5" action="{{ route('login') }}" method="POST">
    @csrf

    <div>
        <label for="email" class="block text-sm font-medium text-zinc-300 mb-2">
            Email
        </label>
        <input id="email" name="email" type="email" autocomplete="email" required
            value="{{ old('email') }}"
            class="appearance-none block w-full px-4 py-3 bg-zinc-800 border border-zinc-700 text-white rounded-lg placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('email') border-red-500 ring-2 ring-red-500 @enderror"
            placeholder="seu@email.com">
        @error('email')
            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-zinc-300 mb-2">
            Senha
        </label>
        <input id="password" name="password" type="password" autocomplete="current-password" required
            class="appearance-none block w-full px-4 py-3 bg-zinc-800 border border-zinc-700 text-white rounded-lg placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('password') border-red-500 ring-2 ring-red-500 @enderror"
            placeholder="••••••••">
        @error('password')
            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <input id="remember" name="remember" type="checkbox" 
                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 bg-zinc-800 border-zinc-700 rounded transition-colors">
            <label for="remember" class="ml-2 block text-sm text-zinc-300">
                Lembrar de mim
            </label>
        </div>

        <div class="text-sm">
            <a href="#" class="font-medium text-indigo-400 hover:text-indigo-300 transition-colors">
                Esqueceu sua senha?
            </a>
        </div>
    </div>

    <div class="pt-2">
        <button type="submit"
            class="group relative w-full flex justify-center items-center gap-2 py-3 px-4 border border-transparent text-sm font-semibold rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-lg hover:shadow-xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            Entrar
        </button>
    </div>

    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-zinc-800"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-2 bg-zinc-900 text-zinc-500">Não tem uma conta?</span>
        </div>
    </div>

    <div>
        <a href="{{ route('register') }}" class="w-full flex justify-center items-center gap-2 py-3 px-4 border-2 border-zinc-700 text-sm font-semibold rounded-lg text-white hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Criar nova conta
        </a>
    </div>
</form>
@endsection
