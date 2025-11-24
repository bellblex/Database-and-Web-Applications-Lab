@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto mt-10">

    <a href="{{ route('projects.show', $task['project']->project_id) }}"
        class="inline-flex items-center text-sm text-slate-500 hover:text-slate-700">
        <i class="bi bi-arrow-left mr-1"></i> Voltar ao projeto
    </a>

    <h1 class="mt-4 text-3xl font-bold text-slate-900">
        {{ $task['name'] }}
    </h1>

    @include('partials.task.details', ['task' => $task])

    @include('partials.task.edit_form', ['task' => $task])

</div>
@endsection
