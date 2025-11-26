<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function search(Request $request)
{
    $userId = $this->userId(); 
    $search = $request->query('search', '');

    if (empty($search)) return ''; 

    $tsQuery = implode(' & ', array_map(fn($word) => $word . ':*', explode(' ', $search)));
    //this uses our db ffs ,however it also uses :* to partial matching
    $projects = DB::table('project')
        ->join('related_to', 'project.project_id', '=', 'related_to.project_id')
        ->where('related_to.user_id', $userId)
        ->whereRaw("project.tsvectors @@ to_tsquery('english', ?)", [$tsQuery])
        ->select('project.project_id', 'project.name', 'project.description')
        ->get();

$tasks = DB::table('task')
    ->join('project', 'task.project_id', '=', 'project.project_id')
    ->join('related_to', 'project.project_id', '=', 'related_to.project_id')
    ->where('related_to.user_id', $userId)
    ->whereRaw("task.tsvectors @@ plainto_tsquery('english', ?)", [$search])
    ->select(
        'task.task_id', 
        'task.name', 
        'task.description', 
        'task.project_id', 
        'project.name as project_name' 
    )
    ->get();


    return view('partials.dashboard.search_results', compact('projects', 'tasks'));
}

    public function __invoke()
    {
        $user   = $this->user();
        $userId = $this->userId();

        // ---------------------------------------------------------
        // USER PROJECT IDS
        // ---------------------------------------------------------
        $userProjectIds = DB::table('related_to')
            ->where('user_id', $userId)
            ->pluck('project_id');


        // ---------------------------------------------------------
        // latest 4 projects & and task statistics
        // ---------------------------------------------------------
        $projectStats = DB::table('project')
            ->join('related_to', 'related_to.project_id', '=', 'project.project_id')
            ->leftJoin('task', 'task.project_id', '=', 'project.project_id')
            ->where('related_to.user_id', $userId)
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
            )
            ->orderByDesc('project.created_at')
            ->limit(4)
            ->get()
            ->map(function ($project) use ($userId) {

                $progress = $project->tasks_total > 0
                    ? round(($project->tasks_done / $project->tasks_total) * 100)
                    : 0;

                // Get user role inside the project -> this can be in BASECONTROLLER?
                $role = DB::table('related_to')
                    ->where('project_id', $project->project_id)
                    ->where('user_id', $userId)
                    ->value('user_role');

                return [
                    'id'             => $project->project_id,
                    'name'           => $project->name,
                    'description'    => $project->description,
                    'progress'       => $progress,
                    'tasks_total'    => (int) $project->tasks_total,
                    'tasks_done'     => (int) $project->tasks_done,
                    'is_coordinator' => $role === 'coordinator',
                ];
            });

        // ---------------------------------------------------------
        // statistics & recent tasks
        // ---------------------------------------------------------
        if ($userProjectIds->isEmpty()) {

            $stats = [
                'total_projects'   => 0,
                'completed_tasks'  => 0,
                'active_tasks'     => 0,
            ];

            $recentTasks = collect();

        } else {

            $stats = [
                'total_projects'  => $userProjectIds->count(),
                'completed_tasks' => Task::whereIn('project_id', $userProjectIds)
                    ->where('status', 'Done')
                    ->count(),
                'active_tasks'    => Task::whereIn('project_id', $userProjectIds)
                    ->where('status', '!=', 'Done')
                    ->count(),
            ];

            $recentTasks = Task::with('project')
                ->whereIn('project_id', $userProjectIds)
                ->orderByDesc('created_at')
                ->limit(4)
                ->get()
                ->map(function (Task $task) {
                    return [
                        'title'       => $task->name,
                        'description' => $task->description,
                        'project'     => optional($task->project)->name,
                        'done'        => $task->status === 'Done',
                    ];
                });
        }

        // ---------------------------------------------------------
        // RETURN DASHBOARD VIEW
        // ---------------------------------------------------------
        return view('pages.dashboard', [
            'user'        => $user,
            'projects'    => $projectStats,
            'stats'       => $stats,
            'recentTasks' => $recentTasks,
        ]);
    }
}
