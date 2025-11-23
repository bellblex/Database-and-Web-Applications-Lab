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

            <!-- Título -->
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

            <!-- Descrição -->
            <div>
                <label class="text-sm font-medium text-slate-900">Descrição</label>
                <textarea name="description"
                          rows="3"
                          maxlength="256"
                          required
                          class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 
                                 focus:outline-none focus:ring-2 focus:ring-atlas-500">{{ old('description') }}</textarea>
            </div>

            <div class="grid gap-4 md:grid-cols-2">

                <!-- Prioridade -->
                <div>
                    <label class="text-sm font-medium text-slate-900">Prioridade</label>
                    <select name="priority"
                            required
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 
                                   focus:outline-none focus:ring-2 focus:ring-atlas-500">
                        @foreach (['Urgent', 'High', 'Medium', 'Low'] as $priority)
                            <option value="{{ $priority }}" @selected(old('priority', 'Medium') === $priority)>
                                {{ $priority }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Prazo -->
                <div>
                    <label class="text-sm font-medium text-slate-900">Prazo</label>
                    <input type="date"
                           name="due_at"
                           required
                           value="{{ old('due_at') }}"
                           min="{{ now()->toDateString() }}"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-slate-900 
                                  focus:outline-none focus:ring-2 focus:ring-atlas-500">
                </div>
            </div>

            <!-- Buttons -->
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