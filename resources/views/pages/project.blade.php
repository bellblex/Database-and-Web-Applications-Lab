@extends('layouts.dashboard')

@section('title', 'Atlas · ' . $project->name)

@section('content')
<div class="flex min-h-screen">
    @include('partials.projects.sidebar', ['user' => $user])

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12 space-y-8">

        {{-- Top Project Info Card --}}
        @include('partials.project.general_info_card', [
            'project' => $project,
            'summary' => $summary
        ])

        {{-- Flash messages --}}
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

            {{-- Tasks --}}
            <div>
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">As minhas Tarefas</h2>
                    </div>
                    <span class="text-sm text-slate-500">{{ $tasks->count() }} totais</span>
                </div>

                <div class="mt-4 divide-y divide-slate-200 rounded-3xl border border-slate-100 bg-white">
                    @forelse ($tasks as $task)
                        <div class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex h-2 w-2 rounded-full 
                                        {{ $task['status'] === 'Done' ? 'bg-emerald-500' : ($task['status'] === 'InProgress' ? 'bg-amber-500' : 'bg-slate-400') }}">
                                    </span>
                                    <p class="font-semibold text-slate-900">{{ $task['name'] }}</p>
                                    <span class="rounded-full px-2 py-0.5 text-xs font-semibold
                                        {{ $task['priority'] === 'Urgent' ? 'bg-rose-50 text-rose-600' : 
                                           ($task['priority'] === 'High' ? 'bg-amber-50 text-amber-600' : 
                                           ($task['priority'] === 'Medium' ? 'bg-sky-50 text-sky-600' : 
                                           'bg-emerald-50 text-emerald-600')) }}">
                                        {{ $task['priority'] }}
                                    </span>
                                </div>

                                <p class="text-sm text-slate-500">{{ $task['description'] }}</p>
                                <p class="text-xs text-slate-400">
                                    {{ $task['due_at'] ? 'Prazo: ' . $task['due_at'] : 'Sem prazo definido' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <form method="POST" action="{{ route('tasks.update', $task['id']) }}"
                                      class="hidden"
                                      data-task-update-form="{{ $task['id'] }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="">
                                </form>

                                <div class="rounded-full border border-slate-200 px-3 py-1">
                                    <select data-task-status="{{ $task['id'] }}"
                                            class="border-0 bg-transparent text-sm text-slate-700 focus:outline-none">
                                        @foreach (['Untouched', 'InProgress', 'Done'] as $status)
                                            <option value="{{ $status }}" @selected($task['status'] === $status)>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <form method="POST" 
                                      action="{{ route('tasks.destroy', $task['id']) }}"
                                      onsubmit="return confirm('Remover esta tarefa?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center rounded-full border border-rose-200 px-3 py-1 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="px-6 py-8 text-center text-sm text-slate-500">
                            Nenhuma tarefa associada ainda.
                        </p>
                    @endforelse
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
