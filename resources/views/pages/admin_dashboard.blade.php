@extends('layouts.dashboard')

@section('title', 'Atlas · Admin Dashboard')

@section('content')
<div class="flex min-h-screen">
    <script>
        window.updateUserRoute = "{{ route('admin.users.update') }}";
        window.blockUserRouteTemplate = "{{ route('admin.users.block', ['user' => '__USER__']) }}";
        window.unblockUserRouteTemplate = "{{ route('admin.users.unblock', ['user' => '__USER__']) }}";
        window.deleteUserRouteTemplate = "{{ route('admin.users.destroy', ['user' => '__USER__']) }}";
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
                            <th class="px-6 py-3 text-left">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                      <tr class="user-row cursor-pointer"
                            data-open-modal="admin-modal"
                            data-id="{{ $user['id'] }}"
                            data-username="{{ $user['username'] }}"
                            data-email="{{ $user['email'] }}"
                            data-is-admin="{{ $user['is_admin'] ? '1' : '0' }}"
                            data-blocked="{{ $user['blocked'] ? '1' : '0' }}"
                            data-block-reason="{{ $user['block_reason'] ?? '' }}">
                            <td class="px-6 py-4">{{ $user['username'] }}</td>
                            <td class="px-6 py-4">{{ $user['email'] }}</td>
                            <td class="px-6 py-4">
                                <span class="{{ $user['is_admin'] ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold">
                                    {{ $user['is_admin'] ? 'Sim' : 'Não' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="{{ $user['blocked'] ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold">
                                    {{ $user['blocked'] ? 'Blocked' : 'Active' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                        @if(empty($users))
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500">No users found.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>

        {{-- "form"  para editar users --}}
        @include('partials.modals.admin_user_modal')
        @include('partials.admin.admin_new_account_modal')


    </main>
</div>


@endsection
