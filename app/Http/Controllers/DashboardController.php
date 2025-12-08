<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function search(Request $request)
    {
        $userId = $this->userId();
        $search = trim($request->query('search', ''));

        if ($search === '') return '';

        $tsQuery = implode(' & ', array_map(fn($w) => "$w:*", explode(' ', $search)));

        // PROJECTS
        $projects = Project::query()
            ->select('project_id', 'name', 'description')
            ->forUser($userId)
            ->whereRaw("project.tsvectors @@ to_tsquery('english', ?)", [$tsQuery])
            ->get();

        // TASKS
        $tasks = Task::query()
            ->with('project:id,name')
            ->whereHas('project.users', fn($q) => $q->where('users.user_id', $userId))
            ->whereRaw("task.tsvectors @@ plainto_tsquery('english', ?)", [$search])
            ->get()
            ->map(fn($t) => [
                'task_id'      => $t->task_id,
                'name'         => $t->name,
                'description'  => $t->description,
                'project_id'   => $t->project_id,
                'project_name' => $t->project?->name,
            ]);

        return view('partials.dashboard.search_results', compact('projects', 'tasks'));
    }

   public function __invoke()
    {
        $user = $this->user();
        $userProjectIds = $user->projectIds();

        // If user belongs to no projects
        if ($userProjectIds->isEmpty()) {
            return view('pages.dashboard', [
                'user'        => $user,
                'projects'    => collect(),
                'stats'       => [
                    'total_projects'  => 0,
                    'completed_tasks' => 0,
                    'active_tasks'    => 0,
                ],
                'recentTasks' => collect(),
            ]);
        }

        // PROJECT STATS
        $projectStats = Project::query()
            ->forUser($user->user_id)
            ->withTaskStats()
            ->orderByDesc('created_at')
            ->limit(4)
            ->get()
            ->map(fn($p) => [
                'id'             => $p->project_id,
                'name'           => $p->name,
                'description'    => $p->description,
                'tasks_total'    => $p->total_tasks,
                'tasks_done'     => $p->completed_tasks,
                'progress'       => $p->progress,
                'is_coordinator' => $p->isCoordinatorFor($user->user_id),
            ]);

        // TOTAL STATS
        $stats = [
            'total_projects'  => $userProjectIds->count(),
            'completed_tasks' => $user->completedTaskCount(),
            'active_tasks'    => $user->activeTaskCount(),
        ];

        // RECENT TASKS
        $recentTasks = Task::with('project')
            ->whereIn('project_id', $userProjectIds)
            ->orderByDesc('created_at')
            ->limit(4)
            ->get()
            ->map(fn($task) => [
                'title'       => $task->name,
                'description' => $task->description,
                'project'     => $task->project?->name,
                'done'        => $task->status === 'Done',
            ]);

    
        return view('pages.dashboard', [
            'user'        => $user,
            'projects'    => $projectStats,
            'stats'       => $stats,
            'recentTasks' => $recentTasks,
        ]);
    }

}
