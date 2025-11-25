<div id="task-modal"
     data-task-modal
     class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/70 backdrop-blur-sm px-4 sm:px-6">

    <div data-task-modal-card class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-xl">

        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-slate-500">Nova tarefa</p>
                <h2 class="text-xl font-semibold text-slate-900">Adicionar tarefa ao projeto</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('projects.tasks.store', $project) }}" class="mt-6 space-y-4">
            @csrf

            {{-- Título --}}
            <div>
                <label class="text-sm font-medium text-slate-900">Título</label>
                <input type="text"
                       data-task-modal-title
                       name="name"
                       value="{{ old('name') }}"
                       required
                       maxlength="80"
                       class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 
                              focus:outline-none focus:ring-2 focus:ring-atlas-500">
            </div>

            {{-- Descrição --}}
            <div>
                <label class="text-sm font-medium text-slate-900">Descrição</label>
                <textarea name="description"
                          rows="3"
                          maxlength="256"
                          required
                          class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 
                                 focus:outline-none focus:ring-2 focus:ring-atlas-500">{{ old('description') }}</textarea>
            </div>

            {{-- PRIORIDADE + PRAZO --}}
            <div class="grid gap-4 md:grid-cols-2">

                <div>
                    <label class="text-sm font-medium text-slate-900">Prioridade</label>
                    <select name="priority"
                            data-modal-priority
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 focus:outline-none">
                        @foreach (['Urgent', 'High', 'Medium', 'Low'] as $priority)
                            <option value="{{ $priority }}" @selected(old('priority', 'Medium') === $priority)>
                                {{ $priority }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-900">Prazo</label>
                    <input type="date"
                           name="due_at"
                           required
                           value="{{ old('due_at') }}"
                           min="{{ now()->toDateString() }}"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 focus:outline-none">
                </div>

            </div>

            {{-- COORDINATOR ONLY SECTION --}}
            @if ($userRole === 'coordinator')
            <div class="mt-4 pt-4 border-t border-slate-200">

                <h3 class="text-sm font-semibold text-slate-900">Atribuições da tarefa</h3>

                {{-- RESPONSÁVEL --}}
                <div class="mt-4">
                    <label class="text-sm font-medium text-slate-900">Responsável</label>
                    <p class="mt-1 text-xs text-slate-500">Insere o email do responsável principal.</p>

                    <div class="mt-2 flex gap-2">
                        <input
                            type="email"
                            id="taskResponsibleInput"
                            placeholder="up20231234@fe.up.pt"
                            required
                            class="flex-1 rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-900
                                   focus:outline-none focus:ring-2 focus:ring-atlas-500"
                        >
                        <button type="button" id="addResponsibleBtn"
                            class="rounded-2xl bg-atlas-500 text-white px-4 py-2 hover:bg-atlas-600">
                            Adicionar
                        </button>
                    </div>

                    <input type="hidden" id="responsiblesField" name="responsibles">
                    <ul id="responsibleList" class="mt-3 space-y-2"></ul>
                </div>

                {{-- ATRIBUÍDOS --}}
                <div class="mt-6">
                    <label class="text-sm font-medium text-slate-900">Atribuídos</label>
                    <p class="mt-1 text-xs text-slate-500">Insere emails dos membros atribuídos à tarefa.</p>

                    <div class="mt-2 flex gap-2">
                        <input
                            type="email"
                            id="taskAssigneeInput"
                            placeholder="up20239999@fe.up.pt"
                            class="flex-1 rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-900
                                   focus:outline-none focus:ring-2 focus:ring-atlas-500"
                        >
                        <button type="button" id="addAssigneeBtn"
                            class="rounded-2xl bg-atlas-500 text-white px-4 py-2 hover:bg-atlas-600">
                            Adicionar
                        </button>
                    </div>

                    <input type="hidden" id="assigneesField" name="assignees">
                    <ul id="assigneeList" class="mt-3 space-y-2"></ul>
                </div>

            </div>
            @endif

            {{-- BUTTONS --}}
            <div class="flex justify-end gap-2 pt-2">
                <button type="button"
                        data-close-task-modal
                        class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">
                    Cancelar
                </button>
                <button type="submit"
                        class="rounded-2xl bg-atlas-500 px-5 py-2 text-sm font-semibold text-white hover:bg-atlas-900">
                    Guardar tarefa
                </button>
            </div>

        </form>
    </div>
</div>
