@if($projects->isEmpty() && $tasks->isEmpty())
    <p class="text-sm text-gray-500">Nenhum resultado encontrado.</p>
@else
    @if(!$projects->isEmpty())
        <h3 class="font-semibold mt-2">Projetos</h3>
        <ul class="list-disc ml-6">
            @foreach($projects as $project)
                <li>
                    <a href="{{ route('projects.show', $project->project_id) }}" class="text-blue-600 hover:underline">
                        {{ $project->name }}
                    </a> - {{ $project->description }}
                </li>
            @endforeach
        </ul>
    @endif

    @if(!$tasks->isEmpty())
        <h3 class="font-semibold mt-2">Tarefas</h3>
        <ul class="list-disc ml-6">
            @foreach($tasks as $task)
                <li>
                        <a href="{{ route('tasks.show', $task->task_id) }}" class="text-blue-600 hover:underline">
            {{ $task->name }}
        </a>
        (Projeto: 
        <a href="{{ route('projects.show', $task->project_id) }}" class="text-blue-600 hover:underline">
            {{ $task->project_name }}
        </a>) - {{ $task->description }}

                </li>
            @endforeach
        </ul>
    @endif
@endif
