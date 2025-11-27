<div id="task-settings-{{ $taskId }}" 
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
     data-modal>

    <div class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-xl relative">

        {{-- Close button --}}
        <button class="absolute top-3 right-3 text-slate-500 hover:text-slate-800"
                data-close-modal>
            <i class="bi bi-x-lg text-lg"></i>
        </button>

        <h2 class="text-xl font-semibold text-slate-900">Gerir Tarefa</h2>
        <p class="text-sm text-slate-500 mt-1">Escolhe uma das ações disponíveis.</p>

        <div class="mt-6 space-y-3">

            {{-- Delete Task --}}
            <form action="{{ route('tasks.destroy', $task['id']) }}" method="POST"
                  onsubmit="return confirm('Tens a certeza que queres eliminar esta tarefa?');">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="w-full rounded-xl bg-rose-600 text-white font-semibold py-2.5 hover:bg-rose-700">
                    <i class="bi bi-trash-fill mr-1"></i> Eliminar Tarefa
                </button>
            </form>

        </div>
    </div>
</div>
