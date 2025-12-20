<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\TaskGroup;
use App\Models\TaskList;
use Illuminate\Http\Request;

class TaskListController extends Controller
{
    public function storeGroup(Request $request, Project $project)
    {
        $this->ensureProjectMembership($project);
        abort_unless($project->roleOf($this->userId()) === 'coordinator', 403);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:256'],
            'label'       => ['nullable', 'string', 'max:80'],
        ]);

        TaskGroup::create([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'label'       => $data['label'] ?? null,
            'project_id'  => $project->project_id,
        ]);

        return back()->with('success', 'Grupo de listas criado com sucesso.');
    }

    public function storeList(Request $request, Project $project)
    {
        $this->ensureProjectMembership($project);
        abort_unless($project->roleOf($this->userId()) === 'coordinator', 403);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:256'],
            'group_id'    => ['required', 'integer'],
        ]);

        $group = TaskGroup::where('project_id', $project->project_id)
            ->where('task_group_id', $data['group_id'])
            ->firstOrFail();

        TaskList::create([
            'name'          => $data['name'],
            'description'   => $data['description'] ?? null,
            'task_group_id' => $group->task_group_id,
        ]);

        return back()->with('success', 'Lista criada com sucesso.');
    }

    public function assign(Request $request, Project $project, TaskList $taskList)
    {
        $this->ensureProjectMembership($project);
        abort_unless($project->roleOf($this->userId()) === 'coordinator', 403);

        abort_unless($taskList->group?->project_id === $project->project_id, 404);

        $data = $request->validate([
            'task_id' => ['required', 'integer'],
        ]);

        $task = $project->tasks()
            ->where('task_id', $data['task_id'])
            ->firstOrFail();

        $task->update(['task_list_id' => $taskList->task_list_id]);

        return back()->with('success', 'Tarefa atribuída à lista.');
    }

    public function assignFromCard(Request $request, Project $project, Task $task)
    {
        $this->ensureProjectMembership($project);
        abort_unless($project->roleOf($this->userId()) === 'coordinator', 403);
        abort_unless($task->project_id === $project->project_id, 404);

        $data = $request->validate([
            'task_list_id' => ['nullable', 'integer'],
        ]);

        $listId = $data['task_list_id'];
        if ($listId) {
            $list = TaskList::where('task_list_id', $listId)
                ->whereHas('group', fn($q) => $q->where('project_id', $project->project_id))
                ->firstOrFail();
            $task->update(['task_list_id' => $list->task_list_id]);
        } else {
            $task->update(['task_list_id' => null]);
        }

        return back()->with('success', 'Lista da tarefa atualizada.');
    }
}
