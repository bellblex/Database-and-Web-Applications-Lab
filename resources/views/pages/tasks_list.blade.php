@extends('layouts.dashboard')

@section('title', 'Atlas · Tarefas')

@section('content')
<div class="flex min-h-screen">
    @include('partials.sidebar', ['user' => $user, 'project' => $project])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12 space-y-12">
     <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-slate-900">Tarefas do Projeto: {{ $project->name }}</h1>
                     <button
                type="button"
                data-open-modal="task-modal"
                class="inline-flex items-center justify-center rounded-2xl bg-atlas-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atlas-900"
            >
                Nova tarefa
            </button>
    </div>    

        {{-- ======================================
            MY TASKS (NON-coordinators only)
        ======================================= --}}
        @if ($userRole !== 'coordinator')
            <section class="space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-900">As minhas tarefas</h2>
                </div>

                <div class="mt-3 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                    @forelse ($myTasks as $task)
                        @include('partials.tasks.task_card', [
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


        {{-- ======================================
            TASKS WHERE I AM RESPONSIBLE
        ======================================= --}}
        @if ($userRole !== 'coordinator' && $responsibleTasks->isNotEmpty())
            <section class="space-y-6">
                <h2 class="text-2xl font-semibold text-slate-900">Tarefas onde sou responsável</h2>

                <div class="mt-3 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                    @foreach ($responsibleTasks as $task)
                        @include('partials.tasks.task_card', [
                            'task' => $task,
                            'canEdit' => $task['can_edit']
                        ])
                    @endforeach
                </div>
            </section>
        @endif


        {{-- ======================================
            ALL TASKS 
        ======================================= --}}
        <section class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-semibold text-slate-900">Todas as tarefas do projeto</h2>

                <div class="flex items-center gap-2">
                    @if ($userRole === 'coordinator')
                    <button
                        type="button"
                        data-open-modal="tags-modal"
                        data-project-id="{{ $project->project_id }}"
                        class="rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        Gerir Tags
                    </button>
                    <a
                            href="{{ route('projects.settings', $project) }}"
                            class="rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            Definições das tarefas 
                        </a>
                    @endif
                </div>
            </div>

            <div id="allTasksList">
                @include('partials.tasks.tasks_list')
            </div>
        </section>

    </main>
</div>

@include('partials.modals.new_task_modal', ['project' => $project])
@include('partials.modals.tags_modal')
@endsection
