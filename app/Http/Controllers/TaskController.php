<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * View all tasks
     */
    public function index(Request $request, Project $project)
    {
        $user = $this->user();

        $searchMine = strtolower($request->input('search_mine'));
        $searchAll  = strtolower($request->input('search_all'));

        /**
         * Base query: tasks the user can see (membership required)
         */
        $baseQuery = Task::with(['project', 'responsible', 'assignee'])
            ->join('related_to', 'related_to.project_id', '=', 'task.project_id')
            ->where('related_to.user_id', $user->user_id)
            ->select('task.*');


        /**
         * ALL TASKS
         */
        $allTasksQuery = clone $baseQuery;

        if ($searchAll) {
            $allTasksQuery->where(function ($q) use ($searchAll) {
                $q->whereRaw('LOWER(task.name) LIKE ?', ["%$searchAll%"])
                ->orWhereRaw('LOWER(task.description) LIKE ?', ["%$searchAll%"]);
            });
        }

        $allTasks = $allTasksQuery
            ->orderByDesc('task.created_at')
            ->get()
            ->map(fn($task) => $task->toArrayForProject($user));


        /**
         * MY TASKS (ONLY assigned to me — not responsible)
         */
        $myTasksQuery = clone $baseQuery;

        $myTasksQuery->where('task.assignee_id', $user->user_id);

        if ($searchMine) {
            $myTasksQuery->where(function ($q) use ($searchMine) {
                $q->whereRaw('LOWER(task.name) LIKE ?', ["%$searchMine%"])
                ->orWhereRaw('LOWER(task.description) LIKE ?', ["%$searchMine%"]);
            });
        }

        $myTasks = $myTasksQuery
            ->orderByDesc('task.created_at')
            ->get()
            ->map(fn($task) => $task->toArrayForProject($user));


        /**
         * RESPONSIBLE TASKS (task_responsible_id = me)
         */
        $responsibleTasksQuery = clone $baseQuery;

        $responsibleTasksQuery->where('task.task_responsible_id', $user->user_id);

        $responsibleTasks = $responsibleTasksQuery
            ->orderByDesc('task.created_at')
            ->get()
            ->map(fn($task) => $task->toArrayForProject($user));


        /**
         * Summary & role
         */
        $summary = $project->computeSummary();

        $projectRole = $project->users()
            ->where('users.user_id', $user->user_id)
            ->first()
            ->pivot
            ->user_role;


        return view('pages.tasks', [
            'user' => $user,
            'project' => $project,
            'myTasks' => $myTasks,
            'responsibleTasks' => $responsibleTasks,
            'allTasks' => $allTasks,
            'summary' => $summary,
            'userRole' => $projectRole,
        ]);
    }



    /**
     * store a new task in a project.
     */
  public function store(Request $request, Project $project)
{
    $user = $this->user();
    $this->authorizeMembership($project->project_id, $user->user_id);

    // Get user role
    $userRole = $project->users()
        ->where('users.user_id', $user->user_id)
        ->first()
        ->pivot
        ->user_role;

    // Basic validation (responsibles required only for coordinator)
    $data = $request->validate([
        'name' => ['required', 'string', 'max:80'],
        'description' => ['required', 'string', 'max:256'],
        'priority' => ['required', 'in:Urgent,High,Medium,Low'],
        'due_at' => ['required', 'date'],
        'responsibles' => [$userRole === 'coordinator' ? 'required' : 'nullable', 'string'],
        'assignees' => ['nullable', 'string'],
    ], [
        'responsibles.required' => 'O coordenador tem de atribuir um responsável à tarefa.',
    ]);

    // Parse JSON arrays
    $responsibleEmails = json_decode($request->responsibles ?? '[]', true);
    $assigneeEmails = json_decode($request->assignees ?? '[]', true);

    if (!is_array($responsibleEmails)) $responsibleEmails = [];
    if (!is_array($assigneeEmails)) $assigneeEmails = [];

    // Resolve responsible user (REQUIRED for coordinator)
    $responsibleUserId = null;

    if (!empty($responsibleEmails)) {
        $email = $responsibleEmails[0];

        $responsibleUser = DB::table('users')
            ->join('related_to', 'related_to.user_id', '=', 'users.user_id')
            ->where('users.email', $email)
            ->where('related_to.project_id', $project->project_id)
            ->first();

        if (!$responsibleUser) {
            return back()
                ->withErrors(['responsibles' => 'Esse utilizador não pertence ao projeto.'])
                ->withInput();
        }

        $responsibleUserId = $responsibleUser->user_id;
    }

    // Resolve assignee user (optional)
    $assigneeUserId = null;

    if (!empty($assigneeEmails)) {
        $email = $assigneeEmails[0];

        $assigneeUser = DB::table('users')
            ->join('related_to', 'related_to.user_id', '=', 'users.user_id')
            ->where('users.email', $email)
            ->where('related_to.project_id', $project->project_id)
            ->first();

        if ($assigneeUser) {
            $assigneeUserId = $assigneeUser->user_id;
        }
    }

    // Create the task
    Task::create([
        ...$data,
        'status' => 'Untouched',
        'effort' => 'Medium',
        'nr_comment' => 0,
        'created_at' => now(),
        'completed_at' => now(),
        'project_id' => $project->project_id,
        'task_responsible_id' => $responsibleUserId,
        'assignee_id' => $assigneeUserId,
    ]);

    return redirect()
        ->route('projects.show', $project)
        ->with('success', 'Tarefa criada com sucesso.');
}




    /**
     * update a task.
     */
   public function update(Request $request, Task $task)
    {
        $user = $this->user();
        $this->authorizeMembership($task->project_id, $user->user_id);
        
        if (!$task->canBeEditedBy($user)) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'priority' => ['required', 'in:Urgent,High,Medium,Low'],
            'due_at' => ['required', 'date'],

            'responsibles' => [$userRole === 'coordinator' ? 'required' : 'nullable', 'string'],
            'assignees' => ['nullable', 'string'],
        ], [
            'responsibles.required' => 'O coordenador tem de atribuir um responsável à tarefa.',
        ]);

        $task->fill($data);

        if ($task->status === 'Done') {
            $task->completed_at = now();
        }

        $task->save();

        return back()->with('success', 'Tarefa atualizada.');
    }


    /**
     * delete a task
     */
    public function destroy(Task $task)
    {
        $user = $this->user();
        $this->authorizeMembership($task->project_id, $user->user_id);
        
        if (!$task->canBeEditedBy($user)) {
            abort(403);
        }

        $task->delete();

        return back()->with('success', 'Tarefa removida.');
    }

   public function show(Task $task)
{
    $user = $this->user();
 $data = $request->validate([
        'name' => ['required', 'string', 'max:80'],
        'description' => ['required', 'string', 'max:256'],
        'priority' => ['required', 'in:Urgent,High,Medium,Low'],
        'due_at' => ['required', 'date'],

        // optional JSON strings
        'responsibles' => ['nullable', 'string'],
        'assignees' => ['nullable', 'string'],
    ]);

    $this->authorizeMembership($task->project_id, $user->user_id);

    $task->load(['project', 'responsible', 'assignee']);

    $task->project->load(['tasks']);

    $projectRole = $task->project->users()
        ->where('users.user_id', $user->user_id)
        ->first()
        ->pivot
        ->user_role;

    $summary = $task->project->computeSummary();

    $data = [
        'id' => $task->task_id,
        'name' => $task->name,
        'description' => $task->description,
        'status' => $task->status,
        'priority' => $task->priority,
        'created_at' => $task->created_at?->format('d M Y'),
        'due_at' => $task->due_at?->format('d M Y'),
        'raw_due_at' => $task->due_at?->format('Y-m-d'),
        'completed_at' => $task->completed_at?->format('d M Y'),
        'project' => $task->project,
        'responsible_name' => $task->responsible?->username,
        'assignee_name' => $task->assignee?->username,
        'is_responsible' => $task->task_responsible_id === $user->user_id,
        'is_assignee' => $task->assignee_id === $user->user_id,
        'is_coordinator' => $projectRole === 'coordinator',
        'can_edit' =>
            $projectRole === 'coordinator' ||
            $task->task_responsible_id === $user->user_id,
    ];

    return view('pages.task', [
        'user' => $user,
        'task' => $data,
        'summary' => $summary,
    ]);
}
}
