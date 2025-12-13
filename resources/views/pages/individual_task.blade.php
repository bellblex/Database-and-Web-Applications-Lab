@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto mt-10 px-4 sm:px-6 lg:px-0">

    {{-- Back link --}}
    <a href="{{ route('projects.show', $task['project']->project_id) }}"
       class="inline-flex items-center text-sm text-slate-500 hover:text-slate-700">
        <i class="bi bi-arrow-left mr-1"></i> Voltar ao projeto
    </a>

    {{-- Title --}}
    <h1 class="mt-4 text-3xl font-bold text-slate-900 break-words">
        {{ $task['name'] }}
    </h1>

    {{-- DETAILS CARD --}}
    @include('partials.tasks.task_details', ['task' => $task])

    {{-- EDIT FORM --}}
    @include('partials.tasks.edit_form', ['task' => $task, 'project' => $project])

</div>

@endsection

@include('partials.modals.task_delete_modal', ['task' => $task])
