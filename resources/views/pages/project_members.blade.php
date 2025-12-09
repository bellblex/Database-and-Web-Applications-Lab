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
    <div id="membersCard"
        class="rounded-3xl bg-white shadow-sm border border-slate-200 p-6 space-y-6">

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
                    <i class="bi bi-search text-slate-400"></i>
                    <input type="text"
                        id="membersSearch"
                        placeholder="Procurar membros por nome ou email"
                        class="w-full border-0 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                </div>
            </div>

            {{-- Buttons --}}
            @if ($isCoordinator)
                <div class="flex items-center gap-2">

                    {{-- Hidden by default, only shows in management mode --}}
                   <button
                        id="addMemberBtn"
                        data-open-modal="add-member-modal"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-purple-700 bg-purple-100 border border-purple-300 px-3 py-2 rounded-full hover:bg-purple-200 hidden">
                        <i class="bi bi-plus-lg text-purple-700"></i>
                        Adicionar membros
                    </button>

                    {{-- Toggle management mode --}}
                    <button id="manageMembersBtn"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-amber-700 bg-amber-100 border border-amber-300 px-3 py-2 rounded-full hover:bg-amber-200">
                        <i class="bi bi-gear-fill text-amber-600"></i>
                        Gerir membros
                    </button>
                </div>
            @endif

        </div>

        {{-- Members list --}}
        <ul id="membersList" class="space-y-3">
            @foreach ($members as $member)
                <li class="member-row flex items-center justify-between border border-slate-100 rounded-xl px-4 py-2"
                    data-member-id="{{ $member->user_id }}">


                    <div class="flex items-center gap-3">
                        <img src="{{ $member->profilePictureUrl() }}"
                            class="h-10 w-10 rounded-full object-cover"
                            alt="Foto de {{ $member->username }}">
                        <div>
                            <p class="font-medium text-slate-900">{{ $member->username }}</p>
                            <p class="text-xs text-slate-500">{{ $member->email }}</p>
                        </div>
                    </div>
                    <div>
                    {{-- Normal view badge --}}
                    <span class="role-badge
                        text-xs font-semibold px-2 py-1 rounded-full uppercase
                        @if ($member->pivot->user_role === 'coordinator')
                            bg-purple-100 text-purple-700
                        @else
                            bg-slate-100 text-slate-600
                        @endif">
                        {{ $member->pivot->user_role }}
                    </span>
                     <div>

                    <button
                        class="promoteMemberBtn hidden text-xs font-semibold text-blue-600 hover:text-blue-800 px-4"
                        data-member-id="{{ $member->user_id }}"
                        data-member-name="{{ $member->username }}"
                        data-open-modal= "make-coordinator-modal"
                        
                    >
                        Tornar coordenador
                    </button>

                    {{-- Hidden remove button --}}
                    
                    <button 
                        class="removeMemberBtn hidden text-xs font-semibold text-red-600 hover:text-red-800"
                        data-member-id="{{ $member->user_id }}"
                        data-member-name="{{ $member->username }}"
                        data-open-modal="remove-member-modal"
                    >
                        Remover do projeto
                    </button>
                </div>
                </div>
                </li>
            @endforeach
        </ul>

    </div>


    </main>
</div>

<!-- ================================================================== -->
<!-- REMOVE MEMBER MODAL -->
<!-- ================================================================== -->
<div
    id="remove-member-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-sm"
>
    <div class="bg-white w-full max-w-md rounded-2xl p-6 shadow-xl space-y-4">

        <h2 class="text-lg font-semibold text-slate-900">
            Remover membro
        </h2>

        <p class="text-sm text-slate-600">
            Tens a certeza que queres remover 
            <span id="removeMemberName" class="font-semibold"></span>
            deste projeto?
        </p>

        <form 
            id="removeMemberForm"
            method="POST"
            data-project-id="{{ $project->project_id }}"
        >
            @csrf
            @method('DELETE')

            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    data-close-modal
                    class="px-4 py-2 rounded-xl border border-slate-300 text-sm"
                >Cancelar</button>

                <button
                    type="submit"
                    class="px-4 py-2 rounded-xl bg-red-600 text-white text-sm"
                >Remover</button>
            </div>
        </form>

    </div>
</div>


<!-- ================================================================== -->
<!-- ADD MEMBER MODAL -->
<!-- ================================================================== -->
<div
    id="add-member-modal"
    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm hidden"
>
    <div class="mx-auto w-full max-w-xl space-y-6">

        <form method="POST"
              action="{{ route('projects.members.add', $project) }}"
              class="space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">

            @csrf

            <div>
                <p class="text-sm text-slate-500">Novo membro</p>
                <h1 class="text-3xl font-semibold text-slate-900">Adicionar membro</h1>
                <p class="mt-2 text-sm text-slate-500">Insere os emails dos utilizadores que queres adicionar ao projeto.</p>
            </div>

            <!-- Email input -->
            <div>
                <label class="text-sm font-medium text-slate-900">Emails</label>

                <div class="mt-2 flex gap-2">
                    <input
                        type="email"
                        id="addMemberEmailInput"
                        placeholder="up20231234@fe.up.pt"
                        class="flex-1 rounded-2xl border border-slate-200 px-4 py-2 text-sm"
                    >
                    <button type="button"
                            id="addMemberToListBtn"
                            class="rounded-2xl bg-atlas-500 text-white px-4 py-2 hover:bg-atlas-600">
                        Adicionar
                    </button>
                </div>

                <input type="hidden" id="addMembersHidden" name="members">

                <ul id="addMemberList" class="mt-3 space-y-2"></ul>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button"
                    data-close-modal
                    class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">
                    Cancelar
                </button>

                <button type="submit"
                    class="rounded-2xl bg-atlas-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atlas-900">
                    Adicionar ao projeto
                </button>
            </div>
        </form>
    </div>
</div>


<!-- ================================================================== -->
<!-- MAKE COORDINATOR -->
<!-- ================================================================== -->
<div
    id="make-coordinator-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-sm"
>
    <div class="bg-white w-full max-w-md rounded-2xl p-6 shadow-xl space-y-4">

        <h2 class="text-lg font-semibold text-slate-900">
            Promover membro a coordenador
        </h2>

        <p class="text-sm text-slate-600">
            Tens a certeza que queres promover o membro  
            <span id="promoteMemberName" class="font-semibold"></span>
            a coordenador deste projeto?
        </p>

       <form 
            id="promoteMemberForm"
            method="POST"
            data-project-id="{{ $project->project_id }}"
        >
            @csrf
            @method('PATCH')

            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    data-close-modal
                    class="px-4 py-2 rounded-xl border border-slate-300 text-sm"
                >Cancelar</button>

                <button
                    type="submit"
                    class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm"
                >Promover</button>
            </div>
        </form>

    </div>
</div>

@endsection
