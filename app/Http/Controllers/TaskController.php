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

        $allowedSorts = ['name', 'status', 'priority', 'due_at', 'created_at', 'responsible', 'assignee'];
        $sortField = $request->input('sort_all', 'due_at');
        if (! in_array($sortField, $allowedSorts, true)) {
            $sortField = 'due_at';
        }
        $sortDirection = strtolower($request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        // -------- ALL TASKS --------
        $allTasks = (clone $base)
            ->search($request->search_all)
            ->orderByField($sortField, $sortDirection)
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

        $viewData = [
            'user'              => $user,
            'project'           => $project,
            'allTasks'          => $allTasks,
            'myTasks'           => $myTasks,
            'responsibleTasks'  => $responsibleTasks,
            'summary'           => $project->computeSummary(),
            'userRole'          => $userRole,
            'isCoordinator'     => $isCoordinator,
            'taskSortField'     => $sortField,
            'taskSortDirection' => $sortDirection,
            'taskSortOptions'   => $allowedSorts,
        ];

        if ($request->ajax() && $request->boolean('only_tasks')) {
            return response()->view('partials.tasks.tasks_list', $viewData);
        }

        return view('pages.tasks_list', $viewData);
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

            'responsible' => $role === 'coordinator'
                                ? ['required', 'email']
                                : ['nullable'],

            'assignee'    => ['nullable', 'email'],
        ]);


        if ($role === 'coordinator') {
            $responsibleId = $project->emailToProjectUserId($data['responsible']);
            $assigneeId    = $project->emailToProjectUserId($data['assignee'] ?? null);

            if (!$responsibleId) {
                return back()->withErrors([
                    'responsible' => 'O responsável indicado não pertence ao projeto.'
                ]);
            }
        } else {
            $responsibleId = $this->userId();
            $assigneeId = null;
        }

        // ------------------------------
        // CREATE TASK
        // ------------------------------
        Task::create([
            ...$data,
            'status'               => 'Untouched',
            'effort'               => 'Medium',
            'nr_comment'           => 0,
            'created_at'           => now(),
            'project_id'           => $project->project_id,
            'task_responsible_id'  => $responsibleId,
            'assignee_id'          => $assigneeId,
        ]);
        
        $task = Task::create([
        ...$data,
        'status'               => 'Untouched',
        'effort'               => 'Medium',
        'nr_comment'           => 0,
        'created_at'           => now(),
        'project_id'           => $project->project_id,
        'task_responsible_id'  => $responsibleId,
        'assignee_id'          => $assigneeId,
    ]);

    if ($assigneeId) {
        $notification = \App\Models\Notification::create([
            'title'       => 'Task Assigned',
            'message_'    => 'You have been assigned to the task: ' . $task->name,
            'created_at'  => now(),
            'receiver_id' => $assigneeId,
            'is_read'     => false,
        ]);

        event(new \App\Events\NotificationEvent($notification));
    }


        return redirect()
            ->route('tasks.index', $project)
            ->with('success', 'Tarefa criada com sucesso.');
    }

    // ============================================================
    // UPDATE TASK
    // ============================================================
    public function update(Request $request, Task $task)
    {
        $this->ensureProjectMembership($task->project);

        $user = $this->user();

        if (! $task->canBeEditedBy($user)) {
            abort(403);
        }

        if ($request->has('status') && ! $request->has('name')) {
            $task->status = $request->status;

            if ($request->status === 'Done') {
                $task->completed_at = now();
            }

            $task->save();
            return back();
        }

        $data = $request->validate([
            'name'        => ['required', 'string'],
            'description' => ['required', 'string'],
            'status'      => ['required', 'in:Untouched,InProgress,Done'],
            'priority'    => ['required', 'in:Urgent,High,Medium,Low'],
            'due_at'      => ['required', 'date'],
            'responsible' => ['nullable', 'integer'],
            'assignee'    => ['nullable', 'integer'],
        ]);

        $project = $task->project;

        $oldAssigneeId = $task->assignee_id;

        if ($task->roleOf($this->userId()) !== 'coordinator') {
            unset($data['responsible'], $data['assignee']);
        } else {

            if (! $project->users
                ->where('pivot.user_role', '!=', 'coordinator')
                ->contains('user_id', $data['responsible'])) {

                return back()->withErrors([
                    'responsible' => 'O responsável não pode ser coordenador.'
                ]);
            }


            if ($data['assignee'] &&
                ! $project->users
                    ->where('pivot.user_role', '!=', 'coordinator')
                    ->contains('user_id', $data['assignee'])) {

                return back()->withErrors([
                    'assignee' => 'O assignee não pode ser coordenador.'
                ]);
            }

            $task->task_responsible_id = $data['responsible'];
            $task->assignee_id = $data['assignee'] ?: null;
        }

        $task->fill($data);
        $task->save();

    
        if (
            $task->assignee_id &&                        
            $task->assignee_id !== $oldAssigneeId     
        ) {
            $notification = \App\Models\Notification::create([
                'title'       => 'Task Assigned',
                'message_'    => 'You have been assigned to the task: ' . $task->name,
                'created_at'  => now(),
                'receiver_id' => $task->assignee_id,
                'is_read'     => false,
            ]);

            event(new \App\Events\NotificationEvent($notification));
        }

        return back()->with('success', 'Tarefa atualizada.');
    }

    // ============================================================
    // DELETE TASK
    // ============================================================
    public function destroy(Task $task)
    {
        $this->ensureProjectMembership($task->project);

        if (!$task->canBeDeletedBy($this->user())) {
            abort(403, 'Acess denied. No permission');
        }

        $project = $task->project;

        $task->delete();

        return redirect()
            ->route('tasks.index', $project)
            ->with('success', 'Tarefa removida.');
    }


    // ============================================================
    // SHOW TASK PAGE
    // ============================================================
  public function show(Task $task)
    {
        $this->ensureProjectMembership($task->project);

        $user = $this->user();

        $task->load(['project', 'responsible', 'assignee']);
        $task->project->load(['tasks', 'users']);

        return view('pages.individual_task', [
            'user'    => $user,
            'task'    => $task->toArrayForProject($user),
            'project' => $task->project,
            'members' => $task->project->users, 
            'summary' => $task->project->computeSummary(),
        ]);
    }
}
