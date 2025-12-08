@extends('layouts.dashboard')

@section('title', 'Atlas · Membros · ' . $project->name)

@section('content')

@php
    $isCoordinator = ($userRole === 'coordinator');
@endphp

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    @include('partials.sidebar', ['user' => $user, 'project' => $project])

    {{-- Main Content --}}
    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12 space-y-8">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">
                Membros do projeto: {{ $project->name }}
            </h1>
            <p class="text-slate-500">
                {{ $summary['team_count'] }} pessoas na equipa
            </p>
        </div>

    {{-- Members List Card --}}
    <div class="rounded-3xl bg-white shadow-sm border border-slate-200 p-6 space-y-6">

        {{-- Header row --}}
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between md:gap-4">

            {{-- Title --}}
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Lista de membros</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Gere e consulta todos os membros deste projeto.
                </p>
            </div>

            {{-- Search --}}
            <div class="w-full md:max-w-md">
                <div class="flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" />
                    </svg>
                    <input
                        type="text"
                        id="membersSearch"
                        placeholder="Procurar membros por nome ou email"
                        class="w-full border-0 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-0"
                    >
                </div>
            </div>

            {{-- Actions (only for coordinator) --}}
            @if ($isCoordinator)
                <div class="flex items-center gap-2">
                    <button
                        class="inline-flex items-center gap-1 text-xs font-semibold text-purple-700 bg-purple-100 border border-purple-300 px-3 py-2 rounded-full hover:bg-purple-200">
                        <i class="bi bi-plus-lg text-purple-700"></i>
                        Adicionar membros
                    </button>

                    <button
                        class="inline-flex items-center gap-1 text-xs font-semibold text-amber-700 bg-amber-100 border border-amber-300 px-3 py-2 rounded-full hover:bg-amber-200">
                        <i class="bi bi-gear-fill text-amber-600"></i>
                        Gerir membros
                    </button>
                </div>
            @endif

        </div>

        {{-- Members list (you can keep your existing loop here) --}}
        <ul class="space-y-3">
            @foreach ($members as $member)
                <li class="flex items-center justify-between border border-slate-100 rounded-xl px-4 py-2">

                    <div class="flex items-center gap-3">
                        <img
                            src="{{ $member->profilePictureUrl() }}"
                            class="h-10 w-10 rounded-full object-cover"
                            alt="Foto de {{ $member->username }}"
                        >
                        <div>
                            <p class="font-medium text-slate-900">{{ $member->username }}</p>
                            <p class="text-xs text-slate-500">{{ $member->email }}</p>
                        </div>
                    </div>

                    <span class="
                        text-xs font-semibold px-2 py-1 rounded-full uppercase
                        @if ($member->pivot->user_role === 'coordinator')
                            bg-purple-100 text-purple-700
                        @else
                            bg-slate-100 text-slate-600
                        @endif
                    ">
                        {{ $member->pivot->user_role }}
                    </span>
                </li>
            @endforeach
        </ul>

    </div>

    </main>
</div>
@endsection
