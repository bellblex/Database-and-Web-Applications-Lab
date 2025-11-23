<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Global tasks page:
     * - Top: my tasks (responsible OR assignee)
     * - Bottom: all tasks from projects where I'm a member
     */
    public function index(Request $request)
    {
        abort_unless(Auth::check(), 403);

        $user = Auth::user();

        $searchMine = $request->input('search_mine');
        $searchAll = $request->input('search_all');

        // tasks from projects where the user is a member
        $baseQuery = Task::query()
            ->join('project', 'project.project_id', '=', 'task.project_id')
            ->join('related_to', function ($join) use ($user) {
                $join->on('related_to.project_id', '=', 'project.project_id')
                     ->where('related_to.user_id', '=', $user->user_id);
            })
            ->select(
                'task.*',
                'project.name as project_name'
            );

        // ----- ALL TASKS -----
        $allTasksQuery = clone $baseQuery;

        if ($searchAll) {
            $searchAllLower = mb_strtolower($searchAll);
            $allTasksQuery->where(function ($q) use ($searchAllLower) {
                $q->whereRaw('LOWER(task.name) LIKE ?', ['%' . $searchAllLower . '%'])
                  ->orWhereRaw('LOWER(task.description) LIKE ?', ['%' . $searchAllLower . '%']);
            });
        }

        $allTaskRecords = $allTasksQuery
            ->orderByDesc('task.created_at')
            ->get();

        // ----- MY TASKS (responsible OR assignee) -----
        $myTasksQuery = clone $baseQuery;
        $myTasksQuery->where(function ($q) use ($user) {
            $q->where('task.task_responsible_id', $user->user_id)
              ->orWhere('task.assignee_id', $user->user_id);
        });

        if ($searchMine) {
            $searchMineLower = mb_strtolower($searchMine);
            $myTasksQuery->where(function ($q) use ($searchMineLower) {
                $q->whereRaw('LOWER(task.name) LIKE ?', ['%' . $searchMineLower . '%'])
                  ->orWhereRaw('LOWER(task.description) LIKE ?', ['%' . $searchMineLower . '%']);
            });
        }

        $myTaskRecords = $myTasksQuery
            ->orderByDesc('task.created_at')
            ->get();

        // Map to simple arrays
       $mapTask = function ($task) use ($user) {

        // fetch responsible + assignee usernames
        $responsible = DB::table('users')
            ->where('user_id', $task->task_responsible_id)
            ->value('username');

        $assignee = $task->assignee_id
            ? DB::table('users')->where('user_id', $task->assignee_id)->value('username')
            : null;

        return [
            'id' => $task->task_id,
            'name' => $task->name,
            'description' => $task->description,
            'status' => $task->status,
            'priority' => $task->priority,
            'due_at' => $task->due_at ? Carbon::parse($task->due_at)->format('d M Y') : null,
            'raw_due_at' => $task->due_at,
            'created_at' => $task->created_at,
            'project_name' => $task->project_name,

            'task_responsible_id' => $task->task_responsible_id,
            'task_responsible_name' => $responsible,

            'assignee_id' => $task->assignee_id,
            'assignee_name' => $assignee,

            'is_mine' =>
                $task->task_responsible_id == $user->user_id ||
                $task->assignee_id == $user->user_id,
        ];
    };
    

        $myTasks = $myTaskRecords->map($mapTask);
        $allTasks = $allTaskRecords->map($mapTask);

        return view('pages.tasks', [
            'user' => $user,
            'myTasks' => $myTasks,
            'allTasks' => $allTasks,
        ]);
    }

    public function store(Request $request, Project $project)
    {
        $user = Auth::user();
        $this->authorizeMembership($project->project_id, $user->user_id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'priority' => ['required', 'in:Urgent,High,Medium,Low'],
            'due_at' => ['required', 'date'],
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
            'due_at' => $data['due_at'],
            'project_id' => $project->project_id,
            'task_responsible_id' => $user->user_id, 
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
