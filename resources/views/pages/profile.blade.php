@extends('layouts.dashboard')

@section('title', 'Atlas · Perfil')

@section('content')
    @php
        $joinedAt = $user->created_at
            ? \Illuminate\Support\Carbon::parse($user->created_at)->format('d M Y')
            : null;
    @endphp

    <div class="flex min-h-screen">
        <aside class="hidden w-64 flex-shrink-0 flex-col border-r border-slate-200 bg-white px-6 py-8 md:sticky md:top-0 md:flex md:h-screen md:overflow-y-auto">
            <div class="text-2xl font-semibold text-slate-900">Atlas</div>
            <nav class="mt-10 flex flex-col gap-1 text-sm font-medium text-slate-500">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Dashboard</a>
                <a href="{{ route('projects') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Projetos</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Tarefas</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Equipa</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Calendário</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Analytics</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Configurações</a>
                <a href="{{ route('profile') }}" class="flex items-center gap-3 rounded-xl bg-atlas-50 px-4 py-3 text-slate-900">
                    <span class="h-2 w-2 rounded-full bg-atlas-500"></span> Perfil
                </a>
            </nav>
            <div class="mt-auto rounded-2xl bg-slate-100 p-4 text-sm text-slate-600">
                <p class="font-semibold text-slate-900">{{ $user->username }}</p>
                <p>{{ $user->email }}</p>
                <a href="{{ route('logout') }}" class="mt-3 inline-flex items-center text-xs font-semibold text-atlas-500 hover:text-atlas-900">
                    Terminar sessão
                </a>
            </div>
        </aside>

        <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-col gap-1">
                    <p class="text-sm text-slate-500">Área pessoal</p>
                    <h1 class="text-3xl font-semibold text-slate-900">Perfil e preferências</h1>
                    <p class="text-sm text-slate-500">Ao manteres os teus dados atualizados garantes uma colaboração fluída em Atlas.</p>
                </div>
                <a href="#" class="inline-flex h-12 items-center justify-center rounded-2xl bg-atlas-500 px-6 text-sm font-semibold text-white transition hover:bg-atlas-900">
                    Editar perfil
                </a>
            </div>

            <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Projetos ativos</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['projects'] }}</p>
                    <p class="text-xs text-slate-400">Onde tens participação direta</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Tarefas concluídas</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['completed_tasks'] }}</p>
                    <p class="text-xs text-slate-400">Snapshot do histórico recente</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Tarefas ativas</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['active_tasks'] }}</p>
                    <p class="text-xs text-slate-400">Acompanhamento em aberto</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Membro desde</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $joinedAt ?? '—' }}</p>
                    <p class="text-xs text-slate-400">Data de criação da conta</p>
                </div>
            </section>

            <section class="mt-10 grid gap-6 lg:grid-cols-2">
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <header class="mb-6">
                        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Informação pessoal</p>
                        <h2 class="text-xl font-semibold text-slate-900">Identidade e contacto</h2>
                    </header>
                    <dl class="space-y-4 text-sm text-slate-600">
                        <div class="rounded-2xl border border-slate-100 px-4 py-3">
                            <dt class="text-xs font-semibold uppercase tracking-widest text-slate-400">Nome de utilizador</dt>
                            <dd class="text-base font-medium text-slate-900">{{ $user->username }}</dd>
                        </div>
                        <div class="rounded-2xl border border-slate-100 px-4 py-3">
                            <dt class="text-xs font-semibold uppercase tracking-widest text-slate-400">Email</dt>
                            <dd class="text-base font-medium text-slate-900">{{ $user->email }}</dd>
                        </div>
                        <div class="rounded-2xl border border-slate-100 px-4 py-3">
                            <dt class="text-xs font-semibold uppercase tracking-widest text-slate-400">Data de adesão</dt>
                            <dd class="text-base font-medium text-slate-900">{{ $joinedAt ?? 'Não disponível' }}</dd>
                        </div>
                    </dl>
                </article>

                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <header class="mb-6">
                        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Preferências</p>
                        <h2 class="text-xl font-semibold text-slate-900">Notificações e segurança</h2>
                    </header>
                    <div class="space-y-4 text-sm text-slate-600">
                        <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3">
                            <div>
                                <p class="font-semibold text-slate-900">Resumo semanal</p>
                                <p class="text-xs text-slate-500">Recebe um email com o progresso das equipas.</p>
                            </div>
                            <span class="inline-flex h-8 items-center rounded-full bg-emerald-50 px-3 text-xs font-semibold text-emerald-600">Ativo</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3">
                            <div>
                                <p class="font-semibold text-slate-900">Alertas em tempo-real</p>
                                <p class="text-xs text-slate-500">Notificações críticas diretamente no painel.</p>
                            </div>
                            <span class="inline-flex h-8 items-center rounded-full bg-slate-100 px-3 text-xs font-semibold text-slate-500">Brevemente</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3">
                            <div>
                                <p class="font-semibold text-slate-900">Autenticação</p>
                                <p class="text-xs text-slate-500">Dá prioridade à verificação em dois fatores.</p>
                            </div>
                            <button class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Gerir</button>
                        </div>
                    </div>
                </article>
            </section>

            <section class="mt-10">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">Projetos recentes</h2>
                    <a href="{{ route('projects') }}" class="text-sm font-medium text-atlas-500 hover:text-atlas-900">Ver todos</a>
                </div>
                <div class="mt-4 rounded-2xl border border-slate-200 bg-white">
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentProjects as $project)
                            <div class="flex flex-col gap-2 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $project['name'] }}</p>
                                    <p class="text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($project['description'], 90) }}</p>
                                </div>
                                <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $project['created_at'] ?? '—' }}</span>
                            </div>
                        @empty
                            <p class="px-6 py-8 text-center text-sm text-slate-500">Ainda não participas em projetos ativos. Junta-te ao primeiro através da área de projetos.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </main>
    </div>
@endsection
