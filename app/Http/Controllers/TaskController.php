<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * View all tasks
     */
    public function index(Request $request)
    {
        $user = $this->user();

        $searchMine = strtolower($request->input('search_mine'));
        $searchAll  = strtolower($request->input('search_all'));

        /** base tasks visible to a user **/
        $baseQuery = Task::with(['project', 'responsible', 'assignee'])
            ->join('related_to', 'related_to.project_id', '=', 'task.project_id')
            ->where('related_to.user_id', $user->user_id)
            ->select('task.*');


        /** all tasks **/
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
            ->map->toArrayForList();


        /** my tasks **/
        $myTasksQuery = clone $baseQuery;
        $myTasksQuery->where(function ($q) use ($user) {
            $q->where('task.task_responsible_id', $user->user_id)
              ->orWhere('task.assignee_id', $user->user_id);
        });

        if ($searchMine) {
            $myTasksQuery->where(function ($q) use ($searchMine) {
                $q->whereRaw('LOWER(task.name) LIKE ?', ["%$searchMine%"])
                  ->orWhereRaw('LOWER(task.description) LIKE ?', ["%$searchMine%"]);
            });
        }

        $myTasks = $myTasksQuery
            ->orderByDesc('task.created_at')
            ->get()
            ->map->toArrayForList();


        return view('pages.tasks', [
            'user' => $user,
            'myTasks' => $myTasks,
            'allTasks' => $allTasks,
        ]);
    }


    /**
     * store a new task in a project.
     */
    public function store(Request $request, Project $project)
    {
        $user = $this->user();
        $this->authorizeMembership($project->project_id, $user->user_id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'priority' => ['required', 'in:Urgent,High,Medium,Low'],
            'due_at' => ['required', 'date'],
        ]);

        Task::create([
            ...$data,
            'status' => 'Untouched',
            'effort' => 'Medium',
            'nr_comment' => 0,
            'created_at' => now(),
            'completed_at' => now(),
            'project_id' => $project->project_id,
            'task_responsible_id' => $user->user_id,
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

        $data = $request->validate([
            'status' => ['required', 'in:Untouched,InProgress,Done'],
            'priority' => ['nullable', 'in:Urgent,High,Medium,Low'],
            'due_at' => ['nullable', 'date'],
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

        $task->delete();

        return back()->with('success', 'Tarefa removida.');
    }
}
