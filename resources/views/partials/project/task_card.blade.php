<div class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">

    {{-- Left side: Task info --}}
    <div class="space-y-1">
        <div class="flex items-center gap-2">

            {{-- Status dot --}}
            <span class="inline-flex h-2 w-2 rounded-full
                {{ $task['status'] === 'Done' ? 'bg-emerald-500' :
                   ($task['status'] === 'InProgress' ? 'bg-amber-500' : 'bg-slate-400') }}">
            </span>

            <p class="font-semibold text-slate-900">{{ $task['name'] }}</p>

            {{-- Priority badge --}}
            <span class="rounded-full px-2 py-0.5 text-xs font-semibold
                {{ $task['priority'] === 'Urgent' ? 'bg-rose-50 text-rose-600' :
                   ($task['priority'] === 'High' ? 'bg-amber-50 text-amber-600' :
                   ($task['priority'] === 'Medium' ? 'bg-sky-50 text-sky-600' :
                   'bg-emerald-50 text-emerald-600')) }}">
                {{ $task['priority'] }}
            </span>
        </div>

        <p class="text-sm text-slate-500">{{ $task['description'] }}</p>

        <p class="text-xs text-slate-400">
            {{ $task['due_at'] ? 'Prazo: ' . $task['due_at'] : 'Sem prazo definido' }}
        </p>
    </div>

    {{-- Right side: Status + Delete --}}
    <div class="flex items-center gap-3">

        {{-- Hidden PATCH form for status changes --}}
        <form method="POST"
              action="{{ route('tasks.update', $task['id']) }}"
              class="hidden"
              data-task-update-form="{{ $task['id'] }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="">
        </form>

        {{-- Status dropdown --}}
        <div class="rounded-full border border-slate-200 px-3 py-1">
            <select data-task-status="{{ $task['id'] }}"
                    class="border-0 bg-transparent text-sm text-slate-700 focus:outline-none">
                @foreach (['Untouched', 'InProgress', 'Done'] as $status)
                    <option value="{{ $status }}" @selected($task['status'] === $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Delete button --}}
        <form method="POST"
              action="{{ route('tasks.destroy', $task['id']) }}"
              onsubmit="return confirm('Remover esta tarefa?');">
            @csrf
            @method('DELETE')

            <button type="submit"
                class="inline-flex items-center rounded-full border border-rose-200 px-3 py-1
                       text-sm font-semibold text-rose-600 hover:bg-rose-50">
                Eliminar
            </button>
        </form>

    </div>
</div>
