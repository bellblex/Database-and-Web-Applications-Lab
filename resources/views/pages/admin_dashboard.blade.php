@extends('layouts.dashboard')

@section('title', 'Atlas · Admin Dashboard')

@section('content')
<div class="flex min-h-screen">
    <script>
        window.updateUserRoute = "{{ route('admin.users.update') }}";
        window.csrfToken = "{{ csrf_token() }}";
    </script>
          @include('partials.admin.admin_sidebar', ['user' => $user])
    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">
        {{-- Page Header --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-6">
            <h1 class="mt-1 text-3xl font-semibold text-slate-900">Painel de Administração</h1>
        </div>

        {{-- Estatiscticas --}}
   
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Número de projetos</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total_projects'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Número de utilizadores</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total_users'] }}</p>
            </div>
        </section>

        @if ($activeTab === 'projects')
        {{-- Tabela de projetos--}}
        <section id="admin-projects-panel" class="rounded-2xl border border-slate-200 bg-white mb-8">
            <div class="flex justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="text-xl font-semibold text-slate-900">Projetos</h2>
                <span class="text-sm text-slate-500">{{ count($projects ?? []) }} registos</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wide">
                        <tr>
                            <th class="px-6 py-3 text-left">Nome</th>
                            <th class="px-6 py-3 text-left">Estado</th>
                            <th class="px-6 py-3 text-left">Progresso</th>
                            <th class="px-6 py-3 text-left">Equipa</th>
                            <th class="px-6 py-3 text-left">Criado em</th>
                            <th class="px-6 py-3 text-left">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                        @php
                            $statusClass = match($project['status']) {
                                'Completed' => 'bg-emerald-50 text-emerald-600',
                                'In Progress' => 'bg-amber-50 text-amber-600',
                                'Suspended' => 'bg-rose-50 text-rose-600',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <tr class="border-b border-slate-50">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $project['name'] }}</td>
                            <td class="px-6 py-4">
                                <span class="{{ $statusClass }} inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $project['status'] }}
                                </span>
                                @if($project['is_suspended'] && $project['suspension_reason'])
                                    <p class="mt-1 text-xs text-rose-500">Razão: {{ $project['suspension_reason'] }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <div class="flex items-center justify-between text-xs text-slate-500">
                                        <span>{{ $project['progress'] }}%</span>
                                        <span>
                                            @if($project['is_suspended'])
                                                Suspenso
                                            @elseif($project['is_archived'])
                                                Arquivado
                                            @else
                                                Ativo
                                            @endif
                                        </span>
                                    </div>
                                    <div class="h-2 rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full bg-atlas-500" style="width: {{ $project['progress'] }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">{{ $project['members'] }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $project['created_at'] }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.projects.show', $project['id']) }}"
                                       class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-atlas-200 hover:bg-atlas-50 hover:text-atlas-600">
                                        Ver detalhes
                                    </a>
                                    @if(!$project['is_suspended'])
                                    <button type="button"
                                            class="rounded-xl border border-amber-200 px-4 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-50 open-suspend-modal"
                                            data-suspend-route="{{ route('admin.projects.suspend', $project['id']) }}"
                                            data-project-name="{{ $project['name'] }}">
                                        Suspender
                                    </button>
                                    @else
                                    <form method="POST"
                                          action="{{ route('admin.projects.unsuspend', $project['id']) }}"
                                          data-admin-action="unsuspend-project"
                                          data-success-message="Projeto reativado com sucesso."
                                          data-error-message="Não foi possível reativar o projeto."
                                          data-reload="true">
                                        @csrf
                                        <button class="rounded-xl border border-emerald-200 px-4 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">
                                            Reativar
                                        </button>
                                    </form>
                                    @endif
                                    <form method="POST"
                                          action="{{ route('admin.projects.destroy', $project['id']) }}"
                                          data-admin-action="delete-project"
                                          data-success-message="Projeto eliminado com sucesso."
                                          data-error-message="Não foi possível eliminar o projeto."
                                          data-reload="true"
                                          onsubmit="return confirm('Eliminar o projeto e todo o seu conteúdo? Esta ação é irreversível.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-xl border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Sem projetos registrados.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        @else
        {{-- Tabela de users--}}
        <section class="rounded-3xl border border-slate-200 bg-white">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="text-xl font-semibold text-slate-900">Todos os utilizadores</h2>
                <div class="flex gap-2 mt-2 sm:mt-0">
                    <input type="text" id="userSearch" placeholder="Pesquisar..."
                        class="w-64 rounded-xl border px-4 py-2 text-sm text-slate-700">
                    <button type="button" data-open-modal="addNewAccount" id="addNewAccount" 
                            class="rounded-2xl bg-atlas-500 text-white px-4 py-2 hover:bg-atlas-600">
                        Adicionar Conta
                    </button>
                </div>
            </div>


            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm" id="usersTable">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wide">
                        <tr>
                            <th class="px-6 py-3 text-left">Username</th>
                            <th class="px-6 py-3 text-left">Email</th>
                            <th class="px-6 py-3 text-left">Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                      <tr class="user-row cursor-pointer"
                            data-open-modal="admin-modal"
                            data-id="{{ $user['id'] }}"
                            data-username="{{ $user['username'] }}"
                            data-email="{{ $user['email'] }}"
                            data-is-admin="{{ $user['is_admin'] ? '1' : '0' }}">
                            <td class="px-6 py-4">{{ $user['username'] }}</td>
                            <td class="px-6 py-4">{{ $user['email'] }}</td>
                            <td class="px-6 py-4">
                                <span class="{{ $user['is_admin'] ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold">
                                    {{ $user['is_admin'] ? 'Sim' : 'Não' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                        @if(empty($users))
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-slate-500">No users found.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>

        {{-- "form"  para editar users --}}
        @includeWhen($activeTab === 'users', 'partials.admin.admin_new_account_modal')

       @includeWhen($activeTab === 'users', 'partials.modals.admin_user_modal')
        @endif

    </main>
</div>


@endsection
