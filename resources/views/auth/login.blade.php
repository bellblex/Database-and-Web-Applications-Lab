@extends('layouts.auth')

@section('title', 'Entrar no Atlas')

@section('aside')
    <p class="text-base font-medium text-white">Mantém o pulso do sprint</p>
    <p>Recebe alertas inteligentes quando prioridades mudam, acompanha dependências e centraliza decisões em segundos.</p>
    <div class="mt-6 space-y-2 text-slate-300">
        <p>• Resumos diários automáticos</p>
        <p>• Boards colaborativos em tempo real</p>
        <p>• Segurança empresarial de ponta</p>
    </div>
@endsection

@section('content')
    <div class="mb-8 space-y-3 text-center sm:text-left">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-300">Entrar</p>
        <h1 class="text-3xl font-semibold text-white">Bem-vindo de volta</h1>
        <p class="text-sm text-slate-300">Acede ao painel para continuar o trabalho da tua equipa.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div>
            <label for="email" class="text-sm font-medium text-white">E-mail</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                inputmode="email"
                autocomplete="email"
                @class([
                    'mt-2 w-full rounded-2xl border bg-white/5 px-4 py-3 text-base text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950',
                    'border-rose-500 focus:ring-rose-500' => $errors->has('email'),
                    'border-white/10 focus:ring-cyan-400' => ! $errors->has('email'),
                ])
                placeholder="nome@empresa.com"
            >
            @error('email')
                <p id="email-error" class="mt-2 text-sm text-rose-300" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="text-sm font-medium text-white">Password</label>
                <a href="{{ route('register') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">Criar conta</a>
            </div>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                @class([
                    'mt-2 w-full rounded-2xl border bg-white/5 px-4 py-3 text-base text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950',
                    'border-rose-500 focus:ring-rose-500' => $errors->has('password'),
                    'border-white/10 focus:ring-cyan-400' => ! $errors->has('password'),
                ])
                placeholder="••••••••"
            >
            @error('password')
                <p id="password-error" class="mt-2 text-sm text-rose-300" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-300">
            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-slate-400 bg-slate-900 text-cyan-400 focus:ring-cyan-400">
            Manter sessão iniciada
        </label>

        <button type="submit" class="w-full rounded-full bg-white px-6 py-3 text-base font-semibold text-slate-900 transition hover:bg-slate-100">
            Entrar no Atlas
        </button>

        @if (session('status'))
            <p class="rounded-2xl border border-emerald-400/50 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200" role="status">
                {{ session('status') }}
            </p>
        @endif
    </form>

    <p class="mt-10 text-center text-sm text-slate-400">
        Ainda não tens acesso? <a href="{{ route('register') }}" class="font-semibold text-white hover:text-cyan-200">Cria uma conta gratuita</a>
    </p>
@endsection
