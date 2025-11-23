@extends('layouts.dashboard')

@section('title', 'Atlas · Criar projeto')

@section('content')
    <div class="flex min-h-screen">
        <aside class="hidden w-64 flex-shrink-0 flex-col border-r border-slate-200 bg-white px-6 py-8 md:sticky md:top-0 md:flex md:h-screen md:overflow-y-auto">
            <div class="text-2xl font-semibold text-slate-900">Atlas</div>
            <nav class="mt-10 flex flex-col gap-1 text-sm font-medium text-slate-500">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Dashboard</a>
                <a href="{{ route('projects') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-100">Projetos</a>
            </nav>
            <div class="mt-auto rounded-2xl bg-slate-100 p-4 text-sm text-slate-600">
                <p class="font-semibold text-slate-900">{{ $user->username }}</p>
                <a href="{{ route('logout') }}" class="mt-3 inline-flex items-center text-xs font-semibold text-atlas-500 hover:text-atlas-900">
                    Terminar sessão
                </a>
            </div>
        </aside>

        <main class="flex-1 px-4 py-6 sm:px-8 lg:px-12">
            <div class="mx-auto w-full max-w-3xl space-y-6">
                <div>
                    <p class="text-sm text-slate-500">Novo projeto</p>
                    <h1 class="text-3xl font-semibold text-slate-900">Adicionar projeto</h1>
                    <p class="mt-2 text-sm text-slate-500">Define o nome do projeto e uma descrição curta. Ficas automaticamente associado como membro.</p>
                </div>

                <form method="POST" action="{{ route('projects.store') }}" class="space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    @csrf

                    <div>
                        <label for="name" class="text-sm font-medium text-slate-900">Nome</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="80"
                            class="mt-2 w-full rounded-2xl border {{ $errors->has('name') ? 'border-rose-400 focus:ring-rose-500' : 'border-slate-200 focus:ring-atlas-500' }} bg-white px-4 py-3 text-slate-900 shadow-sm focus:outline-none focus:ring-2"
                        >
                        @error('name')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="text-sm font-medium text-slate-900">Descrição</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            maxlength="256"
                            required
                            class="mt-2 w-full rounded-2xl border {{ $errors->has('description') ? 'border-rose-400 focus:ring-rose-500' : 'border-slate-200 focus:ring-atlas-500' }} bg-white px-4 py-3 text-slate-900 shadow-sm focus:outline-none focus:ring-2"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label for="due_at" class="text-sm font-medium text-slate-900">Prazo principal</label>
                            <input
                                type="date"
                                id="due_at"
                                name="due_at"
                                value="{{ old('due_at') }}"
                                class="mt-2 w-full rounded-2xl border {{ $errors->has('due_at') ? 'border-rose-400 focus:ring-rose-500' : 'border-slate-200 focus:ring-atlas-500' }} bg-white px-4 py-3 text-slate-900 shadow-sm focus:outline-none focus:ring-2"
                            >
                            @error('due_at')
                                <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="task_groups" class="text-sm font-medium text-slate-900">Grupos de tarefas iniciais</label>
                            <p class="mt-2 text-xs text-slate-500">Adiciona-os depois nos detalhes do projeto.</p>
                        </div>
                    </div>

           <div>
    <label class="text-sm font-medium text-slate-900">Convidar membros</label>
    <p class="mt-1 text-xs text-slate-500">Insere emails e adiciona-os à lista.</p>

    <div class="mt-2 flex gap-2">
        <input
            type="email"
            id="memberEmailInput"
            placeholder="email@example.com"
            class="flex-1 rounded-2xl border border-slate-200 px-4 py-2 text-sm"
        >
        <button type="button" id="addMemberBtn"
            class="rounded-2xl bg-atlas-500 text-white px-4 py-2 hover:bg-atlas-600">
            Adicionar
        </button>
    </div>

    <!-- Hidden input that stores JSON array of emails -->
    <input type="hidden" id="members" name="members">

    <ul id="memberList" class="mt-3 space-y-2"></ul>
</div>


                    <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <a href="{{ route('projects') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Cancelar</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-atlas-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atlas-900">Guardar projeto</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('memberEmailInput');
    const list = document.getElementById('memberList');
    const hidden = document.getElementById('members');
    const addBtn = document.getElementById('addMemberBtn');

    let members = [];

    function updateHiddenInput() {
        hidden.value = JSON.stringify(members);
    }

    function renderList() {
        list.innerHTML = '';
        members.forEach((email, index) => {
            const li = document.createElement('li');
            li.className = "flex justify-between items-center rounded-xl border px-4 py-2";

            li.innerHTML = `
                <span>${email}</span>
                <button type="button" data-index="${index}" class="text-rose-500 hover:text-rose-700">
                    Remover
                </button>
            `;

            li.querySelector('button').addEventListener('click', function () {
                members.splice(index, 1);
                renderList();
                updateHiddenInput();
            });

            list.appendChild(li);
        });
    }

    addBtn.addEventListener('click', function () {
        const email = input.value.trim();
        if (email !== "" && !members.includes(email)) {
            members.push(email);
            renderList();
            updateHiddenInput();
            input.value = "";
        }
    });
});
</script>

@endsection
