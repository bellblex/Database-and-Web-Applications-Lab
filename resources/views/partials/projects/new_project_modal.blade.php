<div
    id="create-project-modal"
    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm hidden"
>
    {{-- Click outside closes: use JS (see below), so stop propagation inside the card --}}
    <div
        class="mx-4 w-full max-w-3xl rounded-3xl border border-slate-200 bg-white p-8 shadow-xl"
        onclick="event.stopPropagation()"
    >
        <div class="mb-6">
            <p class="text-sm text-slate-500">Novo projeto</p>
            <h1 class="text-3xl font-semibold text-slate-900">Adicionar projeto</h1>
            <p class="mt-2 text-sm text-slate-500">
                Define o nome do projeto e uma descrição curta. Ficas automaticamente associado como membro.
            </p>
        </div>

        <form method="POST" action="{{ route('projects.store') }}" class="space-y-6">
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
                <label class="text-sm font-medium text-slate-900">Convidar membros (IDs ou emails)</label>
                <textarea
                    id="members"
                    name="members"
                    rows="3"
                    placeholder="up2023..., john@example.com"
                    class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-atlas-500"
                >{{ old('members') }}</textarea>
                <p class="mt-2 text-xs text-slate-500">
                    Separa por vírgulas. Convites reais dependerão da tabela de utilizadores/relacionamentos.
                </p>
            </div>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    onclick="closeCreateProjectModal()"
                    class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                >
                    Cancelar
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-2xl bg-atlas-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atlas-900"
                >
                    Guardar projeto
                </button>
            </div>
        </form>
    </div>
</div>