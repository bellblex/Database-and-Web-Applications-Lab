@extends('layouts.dashboard')

@section('title', 'Atlas · Tarefas')

@section('content')
<div class="flex min-h-screen">
    @include('partials.sidebar', ['user' => $user])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12 space-y-12">

        {{-- ================================
            MY TASKS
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
                        data-open-task-modal
                        class="inline-flex items-center justify-center rounded-2xl bg-atlas-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atlas-900"
                    >
                        Nova tarefa
                    </button>

                    {{-- Search --}}
                    <form method="GET"
                          class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center sm:justify-end">
                        <input type="hidden" name="view" value="mine">

                        <input
                            type="text"
                            name="search_mine"
                            value="{{ request('search_mine') }}"
                            placeholder="Pesquisar minhas tarefas..."
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700
                                   placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-atlas-500 sm:w-80"
                        >

                        <button type="submit"
                                class="h-12 rounded-2xl bg-slate-900 px-4 text-sm font-semibold text-white">
                            Pesquisar
                        </button>
                    </form>
                </div>

                <div class="mt-3 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                    @forelse ($myTasks as $task)
                        @include('partials.task_card', [
                            'task' => $task,
                            'canEdit' => true  {{-- always editable --}}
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
        @if ($responsibleTasks->isNotEmpty())
            <section class="space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-900">
                        Tarefas onde sou responsável
                    </h2>
                </div>

                <div class="mt-3 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                    @foreach ($responsibleTasks as $task)
                        @include('partials.task_card', [
                            'task' => $task,
                            'canEdit' => true
                        ])
                    @endforeach
                </div>
            </section>
        @endif

        {{-- ================================
           ALL TASKS
        ==================================--}}
        <section class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-semibold text-slate-900">Todas as tarefas</h2>
            </div>

            <form method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                <input type="hidden" name="view" value="all">
                <input
                    type="text"
                    name="search_all"
                    value="{{ request('search_all') }}"
                    placeholder="Pesquisar todas as tarefas..."
                    class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700
                           placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-atlas-500 sm:w-80"
                >

                <button type="submit"
                        class="h-12 rounded-2xl bg-slate-900 px-4 text-sm font-semibold text-white">
                    Pesquisar
                </button>
            </form>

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
@include('partials.project.task_modal', ['project' => $project])
@endsection
