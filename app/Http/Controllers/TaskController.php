<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    // ============================================================
    // VIEW TASK LIST PAGE
    // ============================================================
    public function index(Request $request, Project $project)
    {
        $user = $this->user();

        // Base query moved to model
        $base = Task::visibleTo($user->user_id, $project->project_id);

        // ------- ALL TASKS -------
        $allTasks = (clone $base)
            ->search($request->search_all)
            ->latest()
            ->get()
            ->map(fn($t) => $t->toArrayForProject($user));

        // Determine if user is coordinator
        $userRole = $project->roleOf($user->user_id);
        $isCoordinator = $userRole === 'coordinator';

        // Coordinator sees no personal lists
        $myTasks = $isCoordinator ? [] :
            (clone $base)->where('assignee_id', $user->user_id)
                        ->search($request->search_mine)
                        ->latest()
                        ->get()
                        ->map(fn($t) => $t->toArrayForProject($user));

        $responsibleTasks = $isCoordinator ? [] :
            (clone $base)->where('task_responsible_id', $user->user_id)
                         ->latest()
                         ->get()
                         ->map(fn($t) => $t->toArrayForProject($user));

        return view('pages.tasks', [
            'user'              => $user,
            'project'           => $project,
            'allTasks'          => $allTasks,
            'myTasks'           => $myTasks,
            'responsibleTasks'  => $responsibleTasks,
            'summary'           => $project->computeSummary(),
            'userRole'          => $userRole,
            'isCoordinator'     => $isCoordinator,
        ]);
    }

    // ============================================================
    // CREATE TASK
    // ============================================================
    public function store(Request $request, Project $project)
    {
        $user = $this->user();
        $this->authorizeMembership($project->project_id, $user->user_id);

        $role = $project->roleOf($user->user_id);

        // Validation
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'priority'    => ['required', 'in:Urgent,High,Medium,Low'],
            'due_at'      => ['required', 'date'],
            'responsibles' => [$role === 'coordinator' ? 'required' : 'nullable'],
            'assignees'    => ['nullable'],
        ]);

        // Resolve responsible/assignee via model helper
        [$responsibleId, $assigneeId] = $this->resolveTaskUsers(
            $project,
            $request->responsibles,
            $request->assignees
        );

        // Create task
        Task::create([
            ...$data,
            'status'   => 'Untouched',
            'effort'   => 'Medium',
            'nr_comment' => 0,
            'created_at' => now(),
            'completed_at' => null,
            'project_id' => $project->project_id,
            'task_responsible_id' => $responsibleId,
            'assignee_id' => $assigneeId,
        ]);

        return redirect()->route('tasks.index', $project)
                         ->with('success', 'Tarefa criada com sucesso.');
    }

    // Helper moved from store()
    private function resolveTaskUsers(Project $project, $responsibles, $assignees)
    {
        $responsibleEmails = json_decode($responsibles ?? '[]', true) ?: [];
        $assigneeEmails    = json_decode($assignees ?? '[]', true) ?: [];

        $responsibleId = $project->emailToProjectUserId($responsibleEmails[0] ?? null);
        $assigneeId    = $project->emailToProjectUserId($assigneeEmails[0] ?? null);

        return [$responsibleId, $assigneeId];
    }

    // ============================================================
    // UPDATE TASK
    // ============================================================
    public function update(Request $request, Task $task)
    {
        $user = $this->user();
        $this->authorizeMembership($task->project_id, $user->user_id);

        if (!$task->canBeEditedBy($user)) abort(403);

        // QUICK STATUS UPDATE
        if ($request->has('status') && !$request->has('name')) {
            $task->status = $request->status;
            $task->completed_at = $request->status === 'Done' ? now() : null;
            $task->save();
            return back();
        }

        // FULL TASK UPDATE
        $data = $request->validate([
            'name'        => ['required', 'string'],
            'description' => ['required', 'string'],
            'priority'    => ['required'],
            'due_at'      => ['required', 'date'],
            'responsibles' => ['nullable'],
            'assignees'    => ['nullable'],
        ]);

        $task->fill($data);
        if ($task->status === 'Done') $task->completed_at = now();
        $task->save();

        return back()->with('success', 'Tarefa atualizada.');
    }

    // ============================================================
    // DELETE TASK
    // ============================================================
    public function destroy(Task $task)
    {
        $user = $this->user();
        $this->authorizeMembership($task->project_id, $user->user_id);

        if (!$task->canBeEditedBy($user)) abort(403);

        $task->delete();
        return back()->with('success', 'Tarefa removida.');
    }

    // ============================================================
    // SHOW SINGLE TASK PAGE
    // ============================================================
    public function show(Task $task)
    {
        $user = $this->user();
        $this->authorizeMembership($task->project_id, $user->user_id);

        $task->load(['project', 'responsible', 'assignee']);
        $task->project->load(['tasks']);

        $role = $task->roleOf($user->user_id);
        $summary = $task->project->computeSummary();

        return view('pages.task', [
            'user'    => $user,
            'task'    => $task->toArrayForProject($user),
            'project' => $task->project,
            'summary' => $summary,
        ]);
    }
}
