@extends('layouts.auth')

@section('title', 'Criar conta no Atlas')

@section('aside')
    <p class="text-base font-medium text-white">Começa em minutos</p>
    <p>Configura objetivos, adiciona a equipa e partilha roadmaps interativos com stakeholders.</p>
    <div class="mt-6 rounded-2xl border border-white/15 bg-white/5 p-4">
        <p class="text-sm text-slate-200">Inclui:</p>
        <ul class="mt-3 space-y-2 text-sm text-slate-300">
            <li>• Quadros ilimitados</li>
            <li>• 5 automações inteligentes</li>
            <li>• Exportação de relatórios</li>
        </ul>
    </div>
@endsection

@section('content')
    <div class="mb-8 space-y-3 text-center sm:text-left">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-300">Registar</p>
        <h1 class="text-3xl font-semibold text-white">Cria a tua conta Atlas</h1>
        <p class="text-sm text-slate-300">Sem cartão de crédito. Começa a colaborar agora.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <div>
            <label for="username" class="text-sm font-medium text-white">Nome</label>
            <input
                id="username"
                type="text"
                name="username"
                value="{{ old('username') }}"
                required
                autofocus
                autocomplete="name"
                @class([
                    'mt-2 w-full rounded-2xl border bg-white/5 px-4 py-3 text-base text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950',
                    'border-rose-500 focus:ring-rose-500' => $errors->has('username'),
                    'border-white/10 focus:ring-cyan-400' => ! $errors->has('username'),
                ])
                placeholder="Joana Costa"
            >
            @error('username')
                <p id="username-error" class="mt-2 text-sm text-rose-300" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="text-sm font-medium text-white">E-mail profissional</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                inputmode="email"
                @class([
                    'mt-2 w-full rounded-2xl border bg-white/5 px-4 py-3 text-base text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950',
                    'border-rose-500 focus:ring-rose-500' => $errors->has('email'),
                    'border-white/10 focus:ring-cyan-400' => ! $errors->has('email'),
                ])
                placeholder="equipa@empresa.com"
            >
            @error('email')
                <p id="email-error" class="mt-2 text-sm text-rose-300" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="text-sm font-medium text-white">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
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

        <div>
            <label for="password-confirm" class="text-sm font-medium text-white">Confirmar password</label>
            <input
                id="password-confirm"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                class="mt-2 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-base text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 focus:ring-offset-slate-950"
                placeholder="Repete a password"
            >
        </div>

        <button type="submit" class="w-full rounded-full bg-white px-6 py-3 text-base font-semibold text-slate-900 transition hover:bg-slate-100">
            Criar conta
        </button>
    </form>

    <p class="mt-10 text-center text-sm text-slate-400">
        Já tens conta? <a href="{{ route('login') }}" class="font-semibold text-white hover:text-cyan-200">Inicia sessão</a>
    </p>
@endsection
