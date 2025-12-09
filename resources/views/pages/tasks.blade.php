@extends('layouts.dashboard')

@section('title', 'Atlas · Tarefas')

@section('content')
<div class="flex min-h-screen">
    @include('partials.sidebar', ['user' => $user, 'project' => $project])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12 space-y-12">

        {{-- ================================
            MY TASKS (ASSIGNEE)
        ==================================--}}
        @if ($userRole !== 'coordinator')
            <section class="space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-900">As minhas tarefas</h2>
                </div>

                <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    {{-- Nova tarefa button (opens modal) --}}
                    @if ($userRole === 'coordinator')
                                <a
                                    href="{{ route('projects.settings', $project) }}"
                                    class="rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                                >
                                    Definições
                                </a>
                    @endif
                    <button
                        type="button"
                        data-open-modal="task-modal"
                        class="inline-flex items-center justify-center rounded-2xl bg-atlas-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atlas-900"
                    >
                        Nova tarefa
                    </button>

                    {{--@include('partials.search')--}}
                </div>

                <div class="mt-3 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                    @forelse ($myTasks as $task)
                        @include('partials.task_card', [
                            'task' => $task,
                            'canEdit' => $task['can_edit']
                        ])
                    @empty
                        <p class="px-6 py-8 text-center text-sm text-slate-500">
                            Não tens nenhuma tarefa atribuída.
                        </p>
                    @endforelse
                </div>
            </section>
        @endif

        {{-- ================================
            TASKS WHERE I AM RESPONSIBLE
        ================================ --}}
        @if ($userRole !== 'coordinator' && $responsibleTasks->isNotEmpty())
            <section class="space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-900">
                        Tarefas onde sou responsável
                    </h2>
                </div>

                {{--@include('partials.search')--}}

                <div class="mt-3 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                    @foreach ($responsibleTasks as $task)
                        @include('partials.task_card', [
                            'task' => $task,
                            'canEdit' => $task['can_edit']   {{-- always true here by rules --}}
                        ])
                    @endforeach
                </div>
            </section>
        @endif

        {{-- ================================
           ALL TASKS IN THIS PROJECT
        ==================================--}}
        <section class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-semibold text-slate-900">
                    Todas as tarefas do projeto
                </h2>
                <button type="button" data-open-modal="task-modal" class="rounded-2xl bg-atlas-500 px-4 py-2 text-white">
                    Nova tarefa
                </button>
            </div>
           
            {{--@include('partials.search')--}}

            <div id="allTasksList">
                @include('partials.tasks.all_tasks_list')
            </div>
        </section>

    </main>
</div>

@include('partials.project.new_task_modal', ['project' => $project])
@endsection

@push('scripts')
    <script>
        (function() {
            const sortForm = document.querySelector('[data-task-sort-form]');
            const tasksContainer = document.getElementById('allTasksList');
            if (!sortForm || !tasksContainer) return;

            const fetchTasks = () => {
                const formData = new FormData(sortForm);
                formData.append('only_all_tasks', '1');
                const params = new URLSearchParams(formData);
                const url = (sortForm.getAttribute('action') || window.location.href).split('?')[0] + '?' + params.toString();

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.text();
                    })
                    .then(html => {
                        tasksContainer.innerHTML = html;
                    })
                    .catch(error => console.error('Failed to fetch tasks:', error));
            };

            sortForm.querySelectorAll('select').forEach(select => {
                select.addEventListener('change', () => fetchTasks());
            });

            const searchInput = sortForm.querySelector('input[name="search_all"]');
            if (searchInput) {
                let debounceId;
                searchInput.addEventListener('input', () => {
                    clearTimeout(debounceId);
                    debounceId = setTimeout(fetchTasks, 400);
                });
            }
        })();
    </script>
@endpush
