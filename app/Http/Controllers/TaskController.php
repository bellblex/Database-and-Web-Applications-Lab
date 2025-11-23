<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $user = Auth::user();
        $this->authorizeMembership($project->project_id, $user->user_id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'priority' => ['required', 'in:Urgent,High,Medium,Low'],
            'due_at' => ['nullable', 'date'],
        ]);

        Task::create([
            'name' => $data['name'],
            'description' => $data['description'],
            'status' => 'Untouched',
            'priority' => $data['priority'],
            'effort' => 'Medium',
            'nr_comment' => 0,
            'created_at' => now()->toDateString(),
            'completed_at' => now()->toDateString(),
            'due_at' => $data['due_at'] ?? null,
            'project_id' => $project->project_id,
            'task_responsible_id' => $user->user_id,
            'assignee_id' => null, //change this later
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Tarefa criada com sucesso.');
    }

    public function update(Request $request, Task $task)
    {
        $user = Auth::user();
        $this->authorizeMembership($task->project_id, $user->user_id);

        $data = $request->validate([
            'status' => ['required', 'in:Untouched,InProgress,Done'],
            'priority' => ['nullable', 'in:Urgent,High,Medium,Low'],
            'due_at' => ['nullable', 'date'],
        ]);

        $task->status = $data['status'];
        if (isset($data['priority'])) {
            $task->priority = $data['priority'];
        }
        if (array_key_exists('due_at', $data)) {
            $task->due_at = $data['due_at'];
        }
        if ($data['status'] === 'Done') {
            $task->completed_at = now()->toDateString();
        }

        $task->save();

        return back()->with('success', 'Tarefa atualizada.');
    }

    public function destroy(Task $task)
    {
        $user = Auth::user();
        $this->authorizeMembership($task->project_id, $user->user_id);

        $task->delete();

        return back()->with('success', 'Tarefa removida.');
    }

    private function authorizeMembership(int $projectId, int $userId): void
    {
        $isMember = DB::table('related_to')
            ->where('project_id', $projectId)
            ->where('user_id', $userId)
            ->exists();

        abort_unless($isMember, 403);
    }
}
