@extends('layouts.dashboard')

@section('title', 'Atlas · ' . $project->name)

@section('content')
<div class="flex min-h-screen">
    @include('partials.sidebar', ['user' => $user, 'project' => $project])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12 space-y-8">

        {{-- General Project Info --}}
        @include('partials.project.general_info_card', [
            'project' => $project,
            'summary' => $summary
        ])

        {{-- Success Message --}}
        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Messages --}}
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


        {{-- ================================
            GRID LAYOUT: Tasks + Right Column
        ================================== --}}
        <section class="grid gap-8 lg:grid-cols-[2fr,1fr]">

            {{-- ---- LEFT : TASKS ---- --}}
            <div>

                @php
                    // ⭐ Coordinator → sees all tasks
                    // ⭐ Normal user → sees tasks where he is responsible OR assigned
                    $visibleTasks = $tasks->filter(function ($t) use ($user, $userRole) {
                        if ($userRole === 'coordinator') {
                            return true;
                        }

                        return $t['assignee_id'] === $user->user_id
                            || $t['task_responsible_id'] === $user->user_id;
                    });
                @endphp

                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">
                        {{ $userRole === 'coordinator' ? 'As tarefas do projeto' : 'As minhas tarefas' }}
                    </h2>
                    <span class="text-sm text-slate-500">{{ $visibleTasks->count() }} visíveis</span>
                </div>

                <div class="mt-4 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">

                    @if ($tasks->isEmpty())
                        <p class="px-6 py-8 text-center text-sm text-slate-500">
                            Nenhuma tarefa associada ainda.
                        </p>

                    @elseif ($visibleTasks->isEmpty())
                        <p class="px-6 py-8 text-center text-sm text-slate-500">
                            Nenhuma tarefa disponível.
                        </p>

                    @else
                        @foreach ($visibleTasks as $task)
                            @include('partials.task_card', [
                                'task' => $task,
                                'canEdit' =>
                                    ($task['is_coordinator']) ||
                                    ($task['task_responsible_id'] === $user->user_id) ||
                                    ($task['assignee_id'] === $user->user_id)
                            ])
                        @endforeach
                    @endif

                </div>
            </div>

            {{-- ---- RIGHT : CRONOGRAM + MEMBERS ---- --}}
            <div class="space-y-6">

                @include('partials.project.cronogram_card', [
                    'summary' => $summary
                ])

                @include('partials.project.members_card', [
                    'members' => $members,
                    'project' => $project,
                    'userRole' => $userRole
                ])

            </div>

        </section>
    </main>
</div>

@include('partials.project.task_modal', ['project' => $project])
@endsection
