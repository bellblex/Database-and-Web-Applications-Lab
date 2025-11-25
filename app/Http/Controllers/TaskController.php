<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // ============================================================
    // VIEW TASK LIST PAGE
    // ============================================================
    public function index(Request $request, Project $project)
    {
        $user = $this->user();
        $this->ensureProjectMembership($project);

        $base = Task::visibleTo($this->userId(), $project->project_id);

        // -------- ALL TASKS --------
        $allTasks = (clone $base)
            ->search($request->search_all)
            ->latest()
            ->get()
            ->map(fn($t) => $t->toArrayForProject($user));

        $userRole = $project->roleOf($this->userId());
        $isCoordinator = $userRole === 'coordinator';

        // Coordinator does not have personal task lists
        $myTasks = $isCoordinator ? [] :
            (clone $base)
                ->where('assignee_id', $this->userId())
                ->search($request->search_mine)
                ->latest()
                ->get()
                ->map(fn($t) => $t->toArrayForProject($user));

        $responsibleTasks = $isCoordinator ? [] :
            (clone $base)
                ->where('task_responsible_id', $this->userId())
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
        $this->ensureProjectMembership($project);

        $role = $project->roleOf($this->userId());

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'priority'    => ['required', 'in:Urgent,High,Medium,Low'],
            'due_at'      => ['required', 'date'],
            'responsibles' => [$role === 'coordinator' ? 'required' : 'nullable'],
            'assignees'    => ['nullable'],
        ]);

        // Parse JSON arrays correctly
        $responsibleEmails = $this->jsonArray($request->responsibles);
        $assigneeEmails    = $this->jsonArray($request->assignees);

        // Resolve IDs via model helper
        $responsibleId = $project->emailToProjectUserId($responsibleEmails[0] ?? null);
        $assigneeId    = $project->emailToProjectUserId($assigneeEmails[0] ?? null);

        if ($role !== 'coordinator' && !$responsibleId) {
            $responsibleId = $this->userId();
        }
        
        Task::create([
            ...$data,
            'status'   => 'Untouched',
            'effort'   => 'Medium',
            'nr_comment' => 0,
            'created_at' => now(),
            'project_id' => $project->project_id,
            'task_responsible_id' => $responsibleId,
            'assignee_id'         => $assigneeId,
        ]);

        return redirect()
            ->route('tasks.index', $project)
            ->with('success', 'Tarefa criada com sucesso.');
    }

    // ============================================================
    // UPDATE TASK
    // ============================================================
    public function update(Request $request, Task $task)
    {
        $this->ensureProjectMembership($task->project_id);
        $user = $this->user();

        if (!$task->canBeEditedBy($user)) {
            abort(403);
        }

        // Quick status update only
        if ($request->has('status') && !$request->has('name')) {
            $task->status = $request->status;
            if ($request->status === 'Done') {
                $task->completed_at = now();
            }
            $task->save();
            return back();
        }

        // Full update
        $data = $request->validate([
            'name'        => ['required', 'string'],
            'description' => ['required', 'string'],
            'status'      => ['required', 'in:Untouched,InProgress,Done'],
            'priority'    => ['required', 'in:Urgent,High,Medium,Low'],
            'due_at'      => ['required', 'date'],
            'responsibles' => ['nullable'],
            'assignees'    => ['nullable'],
        ]);

        $task->fill($data);

        if ($task->status === 'Done') {
            $task->completed_at = now();
        }

        $task->save();

        return back()->with('success', 'Tarefa atualizada.');
    }

    // ============================================================
    // DELETE TASK
    // ============================================================
    public function destroy(Task $task)
    {
        $this->ensureProjectMembership($task->project_id);

        if (!$task->canBeEditedBy($this->user())) {
            abort(403);
        }

        $task->delete();

        return back()->with('success', 'Tarefa removida.');
    }

    // ============================================================
    // SHOW SINGLE TASK PAGE
    // ============================================================
    public function show(Task $task)
    {
        $this->ensureProjectMembership($task->project_id);

        $user = $this->user();

        $task->load(['project', 'responsible', 'assignee']);
        $task->project->load(['tasks']);

        return view('pages.task', [
            'user'    => $user,
            'task'    => $task->toArrayForProject($user),
            'project' => $task->project,
            'summary' => $task->project->computeSummary(),
        ]);
    }
}
