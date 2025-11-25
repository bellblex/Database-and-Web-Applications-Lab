@if ($task['can_edit'])
<div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

    <h3 class="text-lg font-semibold mb-4 text-slate-900">Editar tarefa</h3>

    <form method="POST" action="{{ route('tasks.update', $task['id']) }}" class="flex flex-col gap-4">
        @csrf
        @method('PATCH')

        {{-- Title --}}
        <div>
            <label class="text-sm text-slate-700">Título</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $task['name']) }}"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                required
            >
        </div>

        {{-- Description --}}
        <div>
            <label class="text-sm text-slate-700">Descrição</label>
            <textarea
                name="description"
                rows="3"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                required
            >{{ old('description', $task['description']) }}</textarea>
        </div>

        {{-- Status --}}
        <div>
            <label class="text-sm text-slate-700">Estado</label>
            <select name="status" class="mt-1 w-full border-slate-300 rounded-lg">
                @foreach(['Untouched', 'InProgress', 'Done'] as $status)
                    <option value="{{ $status }}" @selected($task['status'] === $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Priority --}}
        <div>
            <label class="text-sm text-slate-700">Prioridade</label>
            <select name="priority" class="mt-1 w-full border-slate-300 rounded-lg">
                @foreach(['Urgent','High','Medium','Low'] as $p)
                    <option value="{{ $p }}" @selected($task['priority'] === $p)>
                        {{ $p }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Deadline --}}
        <div>
            <label class="text-sm text-slate-700">Prazo</label>
            <input
                type="date"
                name="due_at"
                value="{{ old('due_at', $task['raw_due_at'] ?? '') }}"
                required
                min="{{ now()->toDateString() }}"
                class="mt-1 w-full rounded-lg border border-slate-300"
            >
        </div>

        <button
            type="submit"
            class="mt-4 inline-flex items-center justify-center rounded-full bg-atlas-500 px-6 py-2 text-white text-sm font-semibold hover:bg-atlas-600"
        >
            Guardar alterações
        </button>

    </form>

</div>
@endif
