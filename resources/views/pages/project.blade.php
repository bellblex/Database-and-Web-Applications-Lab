@extends('layouts.dashboard')

@section('title', 'Atlas · ' . $project->name)

@section('content')
<div class="flex min-h-screen">
    @include('partials.projects.sidebar', ['user' => $user])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12 space-y-8">

        @include('partials.project.general_info_card', [
            'project' => $project,
            'summary' => $summary
        ])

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

                @php
                    $visibleTasks = $tasks->filter(fn($t) => $t['can_view']);
                @endphp

                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">As minhas Tarefas</h2>
                    </div>
                    <span class="text-sm text-slate-500">{{ $tasks->count() }} totais</span>
                </div>

                <div class="mt-4 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">

                    @if ($tasks->isEmpty())
                        <p class="px-6 py-8 text-center text-sm text-slate-500">
                            Nenhuma tarefa associada ainda.
                        </p>

                    @elseif ($visibleTasks->isEmpty())
                        <p class="px-6 py-8 text-center text-sm text-slate-500">
                            Nenhuma tarefa ainda :(
                        </p>

                    @else
                        @foreach ($visibleTasks as $task)
                            @include('partials.project.task_card', ['task' => $task])
                        @endforeach
                    @endif

                </div>
            </div>

            <div class="space-y-6">
                @include('partials.project.cronogram_card', [
                    'summary' => $summary
                ])

                @include('partials.project.members_card', [
                    'members' => $members
                ])
            </div>

        </section>
    </main>
</div>

@include('partials.project.task_modal', ['project' => $project])
@endsection

@push('scripts')
@endpush
