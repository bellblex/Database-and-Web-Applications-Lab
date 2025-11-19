@extends('layouts.dashboard')

@section('title', 'Atlas · ' . $project->name)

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
                <a href="{{ route('logout') }}" class="mt-3 inline-flex items-center text-xs font-semibold text-atlas-500 hover:text-atlas-900">
                    Terminar sessão
                </a>
            </div>
        </aside>

        <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12 space-y-8">
            <div class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between text-sm">
                        <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-atlas-500">
                            <span>&larr;</span> Voltar aos projetos
                        </a>
                        <div class="flex gap-2">
                            <button class="rounded-2xl border border-slate-200 px-4 py-2 text-slate-700">Partilhar</button>
                            <button type="button" data-open-task-modal class="rounded-2xl bg-atlas-500 px-4 py-2 text-white">Nova tarefa</button>
                        </div>
                    </div>
                <div>
                    <p class="text-sm text-slate-500">Projeto</p>
                    <h1 class="text-3xl font-semibold text-slate-900">{{ $project->name }}</h1>
                    <p class="mt-2 text-sm text-slate-500">{{ $project->description }}</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase text-slate-500">Progresso</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $summary['progress'] }}%</p>
                        <div class="mt-2 h-2 rounded-full bg-slate-200">
                            <div class="h-2 rounded-full bg-atlas-500" style="width: {{ $summary['progress'] }}%"></div>
                        </div>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase text-slate-500">Tarefas</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $summary['tasks_ratio'] }}</p>
                        <p class="text-xs text-slate-500">Concluídas / Total</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase text-slate-500">Prazo</p>
                        <p class="mt-2 text-xl font-semibold text-slate-900">{{ $summary['due_date'] ?? 'Sem data' }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase text-slate-500">Equipa</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $summary['team_count'] }}</p>
                        <p class="text-xs text-slate-500">membros</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-4 text-sm font-medium text-slate-500">
                    <span class="rounded-full bg-slate-900 px-3 py-1 text-white">Resumo</span>
                    <span class="rounded-full border border-slate-200 px-3 py-1">Tarefas</span>
                    <span class="rounded-full border border-slate-200 px-3 py-1">Equipa</span>
                    <span class="rounded-full border border-slate-200 px-3 py-1">Atividade</span>
                </div>
            </div>

            @if (session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <span id="task-modal-open-on-error" class="hidden"></span>
            @endif

            <section class="grid gap-8 lg:grid-cols-[2fr,1fr]">
                <div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase text-slate-500">Tarefas ativas</p>
                            <h2 class="text-xl font-semibold text-slate-900">Tarefas</h2>
                        </div>
                        <span class="text-sm text-slate-500">{{ $tasks->count() }} totais</span>
                    </div>
                    <div class="mt-4 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                        @forelse ($tasks as $task)
                            <div class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex h-2 w-2 rounded-full {{ $task['status'] === 'Done' ? 'bg-emerald-500' : ($task['status'] === 'InProgress' ? 'bg-amber-500' : 'bg-slate-400') }}"></span>
                                        <p class="font-semibold text-slate-900">{{ $task['name'] }}</p>
                                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $task['priority'] === 'Urgent' ? 'bg-rose-50 text-rose-600' : ($task['priority'] === 'High' ? 'bg-amber-50 text-amber-600' : ($task['priority'] === 'Medium' ? 'bg-sky-50 text-sky-600' : 'bg-emerald-50 text-emerald-600')) }}">{{ $task['priority'] }}</span>
                                    </div>
                                    <p class="text-sm text-slate-500">{{ $task['description'] }}</p>
                                    <p class="text-xs text-slate-400">{{ $task['due_at'] ? 'Prazo: ' . $task['due_at'] : 'Sem prazo definido' }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <form method="POST" action="{{ route('tasks.update', $task['id']) }}" class="hidden" data-task-update-form="{{ $task['id'] }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="">
                                    </form>
                                    <div class="rounded-full border border-slate-200 px-3 py-1">
                                        <select data-task-status="{{ $task['id'] }}" class="border-0 bg-transparent text-sm text-slate-700 focus:outline-none">
                                            @foreach (['Untouched', 'InProgress', 'Done'] as $status)
                                                <option value="{{ $status }}" @selected($task['status'] === $status)>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <form method="POST" action="{{ route('tasks.destroy', $task['id']) }}" onsubmit="return confirm('Remover esta tarefa?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-full border border-rose-200 px-3 py-1 text-sm font-semibold text-rose-600 hover:bg-rose-50">Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="px-6 py-8 text-center text-sm text-slate-500">Nenhuma tarefa associada ainda.</p>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <h3 class="text-lg font-semibold text-slate-900">Cronograma</h3>
                        <ul class="mt-4 space-y-2 text-sm text-slate-600">
                            <li class="flex items-center justify-between">
                                <span>Início</span>
                                <span>{{ $summary['start_date'] ?? 'N/A' }}</span>
                            </li>
                            <li class="flex items-center justify-between">
                                <span>Prazo</span>
                                <span>{{ $summary['due_date'] ?? 'N/A' }}</span>
                            </li>
                        </ul>
                        <div class="mt-4">
                            <p class="text-xs uppercase text-slate-500">Progresso no tempo</p>
                            <div class="mt-2 h-2 rounded-full bg-slate-200">
                                <div class="h-2 rounded-full bg-atlas-500" style="width: {{ min($summary['progress'], 100) }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">Baseado nas tarefas concluídas.</p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">Membros</h3>
                                <p class="text-sm text-slate-500">{{ $members->count() }} pessoas na equipa</p>
                            </div>
                        </div>
                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                            @forelse ($members as $member)
                                <li class="flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2">
                                    <span>{{ $member->username }}</span>
                                    <span class="text-xs uppercase text-slate-400">{{ $member->user_role }}</span>
                                </li>
                            @empty
                                <li class="text-xs text-slate-400">Sem membros registados.</li>
                            @endforelse
                        </ul>
                        <a href="{{ route('projects') }}" class="mt-4 inline-flex items-center rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-atlas-500 hover:text-atlas-500">Gerir membros</a>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div data-task-modal class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/70 px-4 sm:px-6">
        <div data-task-modal-card class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-slate-500">Nova tarefa</p>
                    <h2 class="text-xl font-semibold text-slate-900">Adicionar tarefa ao projeto</h2>
                </div>
                <button type="button" data-close-task-modal class="rounded-full bg-slate-100 px-3 py-1 text-slate-600 hover:bg-slate-200">Fechar</button>
            </div>
            <form method="POST" action="{{ route('projects.tasks.store', $project) }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-medium text-slate-900">Título</label>
                    <input type="text" data-task-modal-title name="name" value="{{ old('name') }}" required maxlength="80" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 focus:outline-none focus:ring-2 focus:ring-atlas-500">
                </div>
                <div>
                    <label class="text-sm font-medium text-slate-900">Descrição</label>
                    <textarea name="description" rows="3" maxlength="256" required class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 focus:outline-none focus:ring-2 focus:ring-atlas-500">{{ old('description') }}</textarea>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-medium text-slate-900">Prioridade</label>
                        <select name="priority" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 focus:outline-none focus:ring-2 focus:ring-atlas-500">
                            @foreach (['Urgent', 'High', 'Medium', 'Low'] as $priority)
                                <option value="{{ $priority }}" @selected(old('priority', 'Medium') === $priority)>{{ $priority }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-900">Prazo</label>
                        <input type="date" name="due_at" value="{{ old('due_at') }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 focus:outline-none focus:ring-2 focus:ring-atlas-500">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-close-task-modal class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Cancelar</button>
                    <button type="submit" class="rounded-2xl bg-atlas-500 px-5 py-2 text-sm font-semibold text-white hover:bg-atlas-900">Guardar tarefa</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const taskModal = document.querySelector('[data-task-modal]');
        const taskModalCard = taskModal?.querySelector('[data-task-modal-card]');
        const openTaskButtons = document.querySelectorAll('[data-open-task-modal]');
        const closeTaskButtons = document.querySelectorAll('[data-close-task-modal]');
        const taskModalInput = taskModal?.querySelector('[data-task-modal-title]');

        const openTaskModal = () => {
            if (!taskModal) return;
            taskModal.classList.remove('hidden');
            taskModal.style.display = 'flex';
            setTimeout(() => taskModalInput?.focus(), 50);
            document.body.classList.add('overflow-hidden');
        };

        const closeTaskModal = () => {
            if (!taskModal) return;
            taskModal.classList.add('hidden');
            taskModal.style.display = 'none';
            document.body.classList.remove('overflow-hidden');
        };

        openTaskButtons.forEach(button => button.addEventListener('click', openTaskModal));
        closeTaskButtons.forEach(button => button.addEventListener('click', closeTaskModal));

        taskModal?.addEventListener('click', event => {
            if (event.target === taskModal) {
                closeTaskModal();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeTaskModal();
            }
        });

        if (document.getElementById('task-modal-open-on-error')) {
            openTaskModal();
        }

        document.querySelectorAll('[data-task-status]').forEach(select => {
            select.addEventListener('change', event => {
                const taskId = event.target.getAttribute('data-task-status');
                const form = document.querySelector(`[data-task-update-form=\"${taskId}\"]`);
                if (!form) return;
                form.querySelector('[name=\"status\"]').value = event.target.value;
                form.submit();
            });
        });
    </script>
@endpush
