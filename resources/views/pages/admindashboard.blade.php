@extends('layouts.dashboard')

@section('title', 'Atlas · Admin Dashboard')

@section('content')
<div class="flex min-h-screen">
    <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-6">
            <h1 class="mt-1 text-3xl font-semibold text-slate-900">Painel de Administração</h1>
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

        {{-- Users Table --}}
        <section class="rounded-2xl border border-slate-200 bg-white">
            <div class="flex justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="text-xl font-semibold text-slate-900">Todos os utilizadores</h2>
                <input type="text" id="userSearch" placeholder="Pesquisar..."
                    class="w-64 rounded-xl border px-4 py-2 text-sm text-slate-700">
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
                        <tr class="user-row cursor-pointer" data-id="{{ $user['id'] }}" data-username="{{ $user['username'] }}" data-email="{{ $user['email'] }}" data-is-admin="{{ $user['is_admin'] }}">
                            <td class="px-6 py-4">{{ $user['username'] }}</td>
                            <td class="px-6 py-4">{{ $user['email'] }}</td>
                            <td class="px-6 py-4">
                                <span class="{{ $user['is_admin'] ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold">
                                    {{ $user['is_admin'] ? 'Yes' : 'No' }}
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

        {{-- Modal --}}
        <div id="userModal" class="fixed inset-0 hidden z-50 items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-lg">
                <h3 class="text-lg font-semibold text-slate-900 mb-4">Editar Utilizador</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Username</label>
                        <input type="text" id="modalUsername" class="mt-1 w-full rounded-xl border px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" id="modalEmail" class="mt-1 w-full rounded-xl border px-4 py-2 text-sm">
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="modalIsAdmin" class="h-4 w-4 text-atlas-500">
                        <label for="modalIsAdmin" class="text-sm text-slate-700">Admin</label>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button id="modalCancel" class="px-4 py-2 rounded-xl border text-slate-700 hover:bg-slate-50">Cancelar</button>
                    <button id="modalSave" class="px-4 py-2 rounded-xl bg-atlas-500 text-white hover:bg-atlas-600">Guardar</button>
                </div>
            </div>
        </div>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const searchInput = document.getElementById('userSearch');
    const tableRows = Array.from(document.querySelectorAll('#usersTable tbody tr.user-row'));
    const modal = document.getElementById('userModal');
    const modalUsername = document.getElementById('modalUsername');
    const modalEmail = document.getElementById('modalEmail');
    const modalIsAdmin = document.getElementById('modalIsAdmin');
    const modalCancel = document.getElementById('modalCancel');
    const modalSave = document.getElementById('modalSave');

    let selectedUserId = null;

    // --- Filter users
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        tableRows.forEach(row => {
            const username = row.dataset.username.toLowerCase();
            const email = row.dataset.email.toLowerCase();
            row.style.display = username.includes(query) || email.includes(query) ? '' : 'none';
        });
    });

    // --- Open modal
    tableRows.forEach(row => {
        row.addEventListener('click', function() {
            selectedUserId = this.dataset.id;
            modalUsername.value = this.dataset.username;
            modalEmail.value = this.dataset.email;
            modalIsAdmin.checked = this.dataset.isAdmin === '1' || this.dataset.isAdmin === 'true';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    // --- Close modal
    modalCancel.addEventListener('click', function() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    // --- Save changes
    modalSave.addEventListener('click', function() {
        const data = {
            id: selectedUserId,
            username: modalUsername.value,
            email: modalEmail.value,
            is_admin: modalIsAdmin.checked ? 1 : 0
        };

        fetch('{{ route("admin.users.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            if(res.success) {
                // Update table row
                const row = tableRows.find(r => r.dataset.id === selectedUserId);
                row.dataset.username = data.username;
                row.dataset.email = data.email;
                row.dataset.isAdmin = data.is_admin;

                row.cells[0].textContent = data.username;
                row.cells[1].textContent = data.email;
                row.cells[2].querySelector('span').textContent = data.is_admin ? 'Yes' : 'No';
                row.cells[2].querySelector('span').className = data.is_admin ? 'bg-emerald-50 text-emerald-600 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold' : 'bg-amber-50 text-amber-600 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold';

                // Close modal
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            } else {
                alert('Failed to update user.');
            }
        })
        .catch(err => console.error(err));
    });

});
</script>
@endsection
