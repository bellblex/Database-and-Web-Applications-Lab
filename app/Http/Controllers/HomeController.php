<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Show marketing landing for guests and dashboard for authenticated users.
     */
    public function __invoke()
    {
        if (! Auth::check()) {
            return view('pages.home');
        }

        $user = Auth::user();
        $userProjectIds = DB::table('related_to')
            ->where('user_id', $user->user_id)
            ->pluck('project_id');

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

                return [
                    'name' => $project->name,
                    'description' => $project->description,
                    'progress' => $progress,
                    'tasks_total' => (int) $project->tasks_total,
                    'tasks_done' => (int) $project->tasks_done,
                    'next_deadline' => $project->next_deadline
                        ? Carbon::parse($project->next_deadline)->format('d M Y')
                        : null,
                ];
            });

        $stats = [
            'total_projects' => $userProjectIds->count(),
            'completed_tasks' => $userProjectIds->isEmpty()
                ? 0
                : DB::table('task')
                    ->whereIn('project_id', $userProjectIds)
                    ->where('status', 'Done')
                    ->count(),
            'active_tasks' => $userProjectIds->isEmpty()
                ? 0
                : DB::table('task')
                    ->whereIn('project_id', $userProjectIds)
                    ->where('status', '!=', 'Done')
                    ->count(),
        ];

        $recentTasks = $userProjectIds->isEmpty()
            ? collect()
            : DB::table('task')
                ->join('project', 'project.project_id', '=', 'task.project_id')
                ->whereIn('task.project_id', $userProjectIds)
                ->orderByDesc('task.created_at')
                ->limit(5)
                ->get([
                    'task.name as title',
                    'task.description',
                    'task.status',
                    'project.name as project_name',
                ])
                ->map(function ($task) {
                    return [
                        'title' => $task->title,
                        'description' => $task->description,
                        'project' => $task->project_name,
                        'done' => $task->status === 'Done',
                    ];
                });

        return view('pages.dashboard', [
            'user' => $user,
            'projects' => $projectStats,
            'stats' => $stats,
            'recentTasks' => $recentTasks,
        ]);
    }
}
