@extends('layouts.dashboard')

@section('title', 'Atlas · Admin Dashboard')

@section('content')
<div class="flex min-h-screen">

    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-6">
            <div>
                <h1 class="mt-1 text-3xl font-semibold text-slate-900">Painel de Administração</h1>
            </div>
        </div>

        {{-- Statistics Cards --}}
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

        {{-- Users Table with Search --}}
<section x-data="userTable()" class="rounded-2xl border border-slate-200 bg-white">
    {{-- Heading + Search --}}
    <div class="flex justify-between px-6 py-4 border-b border-slate-100">
        <h2 class="text-xl font-semibold text-slate-900">Todos os utilizadores</h2>
        <input type="text" placeholder="Pesquisar..." x-model="search"
            class="w-64 rounded-xl border px-4 py-2 text-sm text-slate-700">
    </div>

    {{-- Users Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-6 py-3 text-left">Username</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Admin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <template x-for="user in filteredUsers()" :key="user.id">
                    <tr @click="openModal(user)" class="hover:bg-slate-50 cursor-pointer">
                        <td class="px-6 py-4" x-text="user.username"></td>
                        <td class="px-6 py-4" x-text="user.email"></td>
                        <td class="px-6 py-4">
                            <span :class="user.is_admin ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600'"
                                  class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold"
                                  x-text="user.is_admin ? 'Yes' : 'No'"></span>
                        </td>
                    </tr>
                </template>
                <tr x-show="filteredUsers().length === 0">
                    <td colspan="3" class="px-6 py-8 text-center text-slate-500">No users found.</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Modal --}}
    <div x-show="modalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-lg">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Editar Utilizador</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Username</label>
                    <input type="text" x-model="selectedUser.username"
                        class="mt-1 w-full rounded-xl border px-4 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" x-model="selectedUser.email"
                        class="mt-1 w-full rounded-xl border px-4 py-2 text-sm">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" x-model="selectedUser.is_admin" id="is_admin" class="h-4 w-4 text-atlas-500">
                    <label for="is_admin" class="text-sm text-slate-700">Admin</label>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button @click="modalOpen = false" class="px-4 py-2 rounded-xl border text-slate-700 hover:bg-slate-50">Cancelar</button>
                <button @click="saveUser()" class="px-4 py-2 rounded-xl bg-atlas-500 text-white hover:bg-atlas-600">Guardar</button>
            </div>
        </div>
    </div>
</section>

<script>
function userTable() {
    return {
        search: '',
        modalOpen: false,
        selectedUser: {},
        users: @json($users),
        filteredUsers() {
            if (!this.search) return this.users;
            return this.users.filter(user =>
                user.username.toLowerCase().includes(this.search.toLowerCase()) ||
                user.email.toLowerCase().includes(this.search.toLowerCase())
            );
        },
        openModal(user) {
            this.selectedUser = {...user};
            this.modalOpen = true;
        },
saveUser() {
    fetch('/admin/users/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(this.selectedUser)
    })
    .then(res => res.json())
    .then(data => {
        let index = this.users.findIndex(u => u.id === this.selectedUser.id);
        if(index !== -1) this.users[index] = {...this.selectedUser};
        this.modalOpen = false;
    })
    .catch(err => console.error(err));
}
    }
}
</script>


    </main>
</div>

