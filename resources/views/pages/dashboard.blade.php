@extends('layouts.dashboard')

@section('title', 'Atlas · Dashboard')

@section('content')
    <div class="flex min-h-screen">
        <aside class="hidden w-64 flex-shrink-0 flex-col border-r border-slate-200 bg-white px-6 py-8 md:sticky md:top-0 md:flex md:h-screen md:overflow-y-auto">
            <div class="text-2xl font-semibold text-slate-900">Atlas</div>
            <nav class="mt-10 flex flex-col gap-1 text-sm font-medium text-slate-500">
                <a href="#" class="flex items-center gap-3 rounded-xl bg-atlas-50 px-4 py-3 text-slate-900">
                    <span class="h-2 w-2 rounded-full bg-atlas-500"></span> Dashboard
                </a>
                <a href="{{ route('projects') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Projetos</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Tarefas</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Equipa</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Calendário</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Analytics</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Configurações</a>
            </nav>
            <a href ="{{ route ('profile') }}"> 
                <div class="mt-auto rounded-2xl bg-slate-100 p-4 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">{{ $user->username }}</p>
                    <a href="{{ route('logout') }}" class="mt-3 inline-flex items-center text-xs font-semibold text-atlas-500 hover:text-atlas-900">
                        Terminar sessão
                    </a>
                </div>
            </a>
        </aside>

        <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm text-slate-500">Bem-vindo de volta, {{ $user->username }}!</p>
                    <h1 class="mt-1 text-3xl font-semibold text-slate-900">Aqui está o que está a acontecer hoje.</h1>
                </div>
                <div class="flex w-full max-w-md items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" />
                    </svg>
                    <input type="text" placeholder="Pesquisar projetos, tarefas ou membros..." class="w-full border-0 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                </div>
            </div>

            <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Projetos ativos</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total_projects'] }}</p>
                    <p class="text-xs text-slate-400">Projetos em que estás envolvido</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Tarefas concluídas</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['completed_tasks'] }}</p>
                    <p class="text-xs text-slate-400">Último snapshot da base de dados</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Tarefas ativas</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['active_tasks'] }}</p>
                    <p class="text-xs text-slate-400">Tarefas com estado diferente de Done</p>
                </div>
            </section>

            <section class="mt-10">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">Projetos ativos</h2>
                    <a href="{{ route('projects') }}" class="text-sm font-medium text-atlas-500 hover:text-atlas-900">Ver tudo</a>
                </div>

                <div class="mt-4 grid gap-6 lg:grid-cols-2">
                    @forelse ($projects as $project)
                        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-lg font-semibold text-slate-900">{{ $project['name'] }}</p>
                            <p class="text-sm text-slate-500">
                                {{ $project['next_deadline'] ? 'Próximo prazo: ' . $project['next_deadline'] : \Illuminate\Support\Str::limit($project['description'], 70) }}
                            </p>
                            <div class="mt-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Progresso</p>
                                <div class="mt-2 h-2 rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full bg-atlas-500" style="width: {{ $project['progress'] }}%"></div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">{{ $project['progress'] }}% completo</p>
                            </div>
                            <div class="mt-6 flex items-center gap-4 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-1">
                                    {{ $project['tasks_total'] }} tarefas
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-1">
                                    {{ $project['tasks_done'] }} concluídas
                                </span>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
                            Ainda não tens projetos associados. Adiciona um a partir do módulo de projetos.
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="mt-10">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">Tarefas recentes</h2>
                    <a href="#" class="text-sm font-medium text-atlas-500 hover:text-atlas-900">Ver todas</a>
                </div>
                <div class="mt-4 rounded-2xl border border-slate-200 bg-white">
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentTasks as $task)
                            <div class="flex flex-col gap-2 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-medium text-slate-900">{{ $task['title'] ?? $task['description'] }}</p>
                                    <p class="text-sm text-slate-500">{{ $task['project'] }}</p>
                                </div>
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $task['done'] ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                    {{ $task['done'] ? 'Concluída' : 'Em progresso' }}
                                </span>
                            </div>
                    @empty
                            <p class="px-6 py-8 text-center text-sm text-slate-500">Sem tarefas registadas ainda.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </main>
    </div>
@endsection
