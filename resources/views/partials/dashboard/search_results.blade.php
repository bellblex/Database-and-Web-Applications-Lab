@if($projects->isEmpty() && $tasks->isEmpty())
    <p class="text-sm text-gray-500">Nenhum resultado encontrado.</p>

@else

    {{-- PROJETOS --}}
    @if($projects->isNotEmpty())
        <h3 class="font-semibold mt-2">Projetos</h3>
        <ul class="list-disc ml-6">
            @foreach($projects as $project)
                <li>
                    <a href="{{ route('projects.show', $project->project_id) }}"
                       class="text-blue-600 hover:underline">
                        {{ $project->name }}
                    </a>
                    @if($project->description)
                        – {{ $project->description }}
                    @endif
                </li>
            @endforeach
        </ul>
    @endif


    {{-- TAREFAS --}}
    @if($tasks->isNotEmpty())
        <h3 class="font-semibold mt-2">Tarefas</h3>
        <ul class="list-disc ml-6">
            @foreach($tasks as $task)
                <li>
                    {{-- Task Name --}}
                    <a href="{{ route('tasks.show', $task->task_id) }}"
                       class="text-blue-600 hover:underline">
                        {{ $task->name }}
                    </a>

                    {{-- Project Name (corrected) --}}
                    @if($task->project)
                        (Projeto:
                        <a href="{{ route('projects.show', $task->project->project_id) }}"
                           class="text-blue-600 hover:underline">
                            {{ $task->project->name }}
                        </a>)
                    @endif

                    {{-- Description --}}
                    @if($task->description)
                        – {{ $task->description }}
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

@endif
