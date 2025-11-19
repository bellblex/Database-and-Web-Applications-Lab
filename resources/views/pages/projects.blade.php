@extends('layouts.dashboard')

@section('title', 'Atlas · Projetos')

@section('content')
    <div class="flex min-h-screen">
        <aside class="hidden w-64 flex-shrink-0 flex-col border-r border-slate-200 bg-white px-6 py-8 md:sticky md:top-0 md:flex md:h-screen md:overflow-y-auto">
            <div class="text-2xl font-semibold text-slate-900">Atlas</div>
            <nav class="mt-10 flex flex-col gap-1 text-sm font-medium text-slate-500">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Dashboard</a>
                <a href="{{ route('projects') }}" class="flex items-center gap-3 rounded-xl bg-atlas-50 px-4 py-3 text-slate-900">
                    <span class="h-2 w-2 rounded-full bg-atlas-500"></span> Projetos
                </a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Tarefas</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Equipa</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Calendário</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Analytics</a>
                <a href="#" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Configurações</a>
            </nav>
            <div class="mt-auto rounded-2xl bg-slate-100 p-4 text-sm text-slate-600">
                <p class="font-semibold text-slate-900">{{ $user->username }}</p>
                <p>Product Manager</p>
                <a href="{{ route('logout') }}" class="mt-3 inline-flex items-center text-xs font-semibold text-atlas-500 hover:text-atlas-900">
                    Terminar sessão
                </a>
            </div>
        </aside>

        <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">
            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Central de projetos</p>
                        <h1 class="text-3xl font-semibold text-slate-900">Todos os projetos em andamento</h1>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('projects.create') }}" class="inline-flex h-12 items-center justify-center rounded-2xl bg-atlas-500 px-6 text-sm font-semibold text-white transition hover:bg-atlas-900">Adicionar projeto</a>
                        <form id="project-filter-form" method="GET" class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                            <input type="hidden" name="status" value="{{ $filters['status'] }}" data-status-field>
                            <input
                                type="text"
                                name="search"
                                value="{{ $filters['search'] }}"
                            placeholder="Pesquisar projetos..."
                            data-project-search
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-atlas-500 sm:w-72"
                            autofocus
                        >
                            <div class="flex gap-2 text-sm">
                                <select name="sort" class="h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-700 focus:outline-none focus:ring-2 focus:ring-atlas-500">
                                    <option value="recent" @selected($filters['sort'] === 'recent')>Mais recente</option>
                                    <option value="oldest" @selected($filters['sort'] === 'oldest')>Mais antigos</option>
                                    <option value="progress" @selected($filters['sort'] === 'progress')>Maior progresso</option>
                                </select>
                                <button type="submit" class="h-12 rounded-2xl bg-slate-900 px-4 text-white">Filtrar</button>
                            </div>
                        </form>
                    </div>
                </div>

                @if (session('success'))
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex flex-wrap gap-3 text-sm font-medium">
                    <button type="button" data-status-filter="all" class="rounded-full px-4 py-2 {{ $filters['status'] === 'all' ? 'bg-slate-900 text-white' : 'border border-slate-200 text-slate-600' }}">
                        Todos os projetos {{ $projects->count() }}
                    </button>
                    <button type="button" data-status-filter="in-progress" class="rounded-full px-4 py-2 {{ $filters['status'] === 'in-progress' ? 'bg-slate-900 text-white' : 'border border-slate-200 text-slate-600' }}">
                        Em progresso
                    </button>
                    <button type="button" data-status-filter="planning" class="rounded-full px-4 py-2 {{ $filters['status'] === 'planning' ? 'bg-slate-900 text-white' : 'border border-slate-200 text-slate-600' }}">
                        Planeamento
                    </button>
                    <button type="button" data-status-filter="completed" class="rounded-full px-4 py-2 {{ $filters['status'] === 'completed' ? 'bg-slate-900 text-white' : 'border border-slate-200 text-slate-600' }}">
                        Concluídos
                    </button>
                </div>

                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($projects as $project)
                        <a href="{{ route('projects.show', $project['id']) }}" class="rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="h-40 w-full overflow-hidden rounded-t-3xl">
                                <img src="{{ $project['image'] }}" alt="{{ $project['name'] }}" class="h-full w-full object-cover">
                            </div>
                            <div class="space-y-4 p-6">
                                <div>
                                    <p class="text-lg font-semibold text-slate-900">{{ $project['name'] }}</p>
                                    <p class="text-sm text-slate-500">{{ $project['description'] }}</p>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        <span>Progresso</span>
                                        <span>{{ $project['progress'] }}%</span>
                                    </div>
                                    <div class="mt-2 h-2 rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full bg-atlas-500" style="width: {{ $project['progress'] }}%"></div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between text-xs text-slate-500">
                                    <div class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1">
                                        <span class="h-2 w-2 rounded-full {{ $project['status'] === 'Completed' ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                                        {{ $project['status'] }}
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10m-13 8h16a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z"/></svg>
                                            {{ $project['date'] }}
                                        </span>
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2m14 0h4v-2a4 4 0 0 0-4-4h-4m-6-5a4 4 0 1 0 0-8 4 4 0 0 0 0 8m6 5H3"/></svg>
                                            {{ $project['members'] }} membros
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </main>
    </div>
@endsection

@push('scripts')
    <script>
        const form = document.getElementById('project-filter-form');
        const searchInput = form?.querySelector('[data-project-search]');
        const statusField = form?.querySelector('[data-status-field]');

        if (form && searchInput) {
            searchInput.focus();
            const len = searchInput.value.length;
            searchInput.setSelectionRange(len, len);

            let debounceId;
            searchInput.addEventListener('input', () => {
                clearTimeout(debounceId);
                debounceId = setTimeout(() => {
                    form.requestSubmit();
                }, 350);
            });
        }

        if (form && statusField) {
            document.querySelectorAll('[data-status-filter]').forEach(button => {
                button.addEventListener('click', () => {
                    statusField.value = button.getAttribute('data-status-filter');
                    form.requestSubmit();
                });
            });
        }
    </script>
@endpush
