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
                    <button
                        type="button"
                        data-open-modal="task-modal"
                        class="inline-flex items-center justify-center rounded-2xl bg-atlas-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atlas-900"
                    >
                        Nova tarefa
                    </button>

                    @include('partials.search')
                </div>

                <div class="mt-3 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                    @forelse ($myTasks as $task)
                        @include('partials.task_card', [
                            'task' => $task,
                            // 👇 use model logic: assignee can't edit unless also responsible/coordinator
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

                @include('partials.search')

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
            </div>

            @include('partials.search')

            <div class="mt-3 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                @forelse ($allTasks as $task)
                    @include('partials.task_card', [
                        'task' => $task,
                        'canEdit' => $task['can_edit']
                    ])
                @empty
                    <p class="px-6 py-8 text-center text-sm text-slate-500">
                        Nenhuma tarefa encontrada.
                    </p>
                @endforelse
            </div>
        </section>

    </main>
</div>

@include('partials.project.new_task_modal', ['project' => $project])
@endsection
