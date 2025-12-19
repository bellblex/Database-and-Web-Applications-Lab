@extends('layouts.dashboard')

@section('title', 'Atlas · Configurações · ' . $project->name)

@section('content')
<div class="flex min-h-screen">

    {{-- Sidebar --}}
    @include('partials.sidebar', ['user' => $user, 'project' => $project])

    {{-- MAIN CONTENT --}}
    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12 space-y-10">
  

        <div>
        <a href="{{ route('projects.show', $project) }}"
        class="inline-flex items-center gap-2 text-slate-500 hover:text-atlas-500">                
        <span>&larr;</span> Voltar à overview
            </a>
            <h1 class="text-2xl font-semibold text-slate-900">Configurações do Projeto</h1>
            <p class="text-slate-500">
                Edita o nome, a descrição do projeto
            </p>
        </div>

        <div class="rounded-3xl bg-white shadow-sm border border-slate-200 p-6 space-y-6 w-full max-w-3xl">

            @if (session('success'))
                <p class="text-green-600 text-sm font-semibold">{{ session('success') }}</p>
            @endif

            <form method="POST" action="{{ route('projects.settings.update', $project) }}" class="space-y-6">
                @csrf
                @method('PATCH')

                <!-- Project Name -->
                <div>
                    <label class="text-sm font-medium text-slate-900">Nome do projeto</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $project->name) }}"
                        class="mt-1 w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm"
                        required
                    >
                    @error('name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label class="text-sm font-medium text-slate-900">Descrição</label>
                    <textarea
                        name="description"
                        rows="4"
                        class="mt-1 w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm"
                        required
                    >{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">
                        Cor do projeto
                    </label>

                    <div class="mt-2 flex items-center gap-4">
                        <input
                            type="color"
                            name="color"
                            value="{{ old('color', $project->color) }}"
                            class="h-10 w-16 rounded border border-slate-300 cursor-pointer"
                        >

                        <span class="text-sm text-slate-500">
                            Esta cor será usada, em especial, no calendário unificado para poderes distinguir tarefas de diferentes projetos!
                        </span>
                    </div>

                    @error('color')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                 <button
                        type="button"
                        data-open-modal="tags-modal"
                        data-project-id="{{ $project->project_id }}"
                        class="rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        Gerir Tags
                    </button>

                <div class="flex justify-end">
                    <button type="submit"
                        class="px-6 py-2 rounded-2xl bg-atlas-500 text-white text-sm font-semibold hover:bg-atlas-900">
                        Guardar alterações
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
@include('partials.modals.tags_modal')