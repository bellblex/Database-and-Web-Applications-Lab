<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Task;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = $this->user();

        // Get project ids where user belongs

         $userProjectIds = DB::table('related_to')
        ->where('user_id', $user->user_id)
        ->pluck('project_id');


        // Latest 4 projects
        $projectStats = DB::table('project')
            ->join('related_to', 'related_to.project_id', '=', 'project.project_id')
            ->leftJoin('task', 'task.project_id', '=', 'project.project_id')
            ->where('related_to.user_id', $user->user_id)
            ->groupBy(
                'project.project_id',
                'project.name',
                'project.description',
                'project.created_at'
            )
            ->select(
                'project.project_id',
                'project.name',
                'project.description',
                DB::raw('COUNT(task.task_id) as tasks_total'),
                DB::raw("COUNT(*) FILTER (WHERE task.status = 'Done') as tasks_done"),
                DB::raw('MIN(task.due_at) as next_deadline')
            )
            ->orderByDesc('project.created_at')
            ->limit(4)
            ->get()
            ->map(function ($project) {
                $progress = $project->tasks_total > 0
                    ? round(($project->tasks_done / $project->tasks_total) * 100)
                    : 0;

                $role = DB::table('related_to')
                    ->where('project_id', $project->project_id)
                    ->where('user_id', Auth::id())
                    ->value('user_role');

                return [
                    'name'   => $project->name,
                    'description' => $project->description,
                    'progress' => $progress,
                    'tasks_total' => (int) $project->tasks_total,
                    'tasks_done'  => (int) $project->tasks_done,
                    'next_deadline' => $project->next_deadline
                        ? Carbon::parse($project->next_deadline)->format('d M Y')
                        : null,
                    'id' => $project->project_id,
                    'is_coordinator' => $role === 'coordinator',
                ];
            });

        // Stats & recent tasks
        if ($userProjectIds->isEmpty()) {
            $stats = [
                'total_projects' => 0,
                'completed_tasks' => 0,
                'active_tasks' => 0,
            ];
            $recentTasks = collect();
        } else {
            $stats = [
                'total_projects' => $userProjectIds->count(),
                'completed_tasks' => Task::whereIn('project_id', $userProjectIds)
                    ->where('status', 'Done')
                    ->count(),
                'active_tasks' => Task::whereIn('project_id', $userProjectIds)
                    ->where('status', '!=', 'Done')
                    ->count(),
            ];

            $recentTasks = Task::with('project')
                ->whereIn('project_id', $userProjectIds)
                ->orderByDesc('created_at')
                ->limit(5)
                ->get()
                ->map(function (Task $task) {
                    return [
                        'title' => $task->name,
                        'description' => $task->description,
                        'project' => optional($task->project)->name,
                        'done' => $task->status === 'Done',
                    ];
                });
        }

        return view('pages.dashboard', [
            'user' => $user,
            'projects' => $projectStats,
            'stats' => $stats,
            'recentTasks' => $recentTasks,
        ]);
    }
}
