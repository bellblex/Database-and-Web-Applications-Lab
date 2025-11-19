<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(Auth::check(), 403);

        $user = Auth::user();
        $search = $request->input('search');
        $statusFilter = $request->input('status', 'all');
        $sort = $request->input('sort', 'recent');

        $taskStats = DB::table('task')
            ->select(
                'project_id',
                DB::raw('COUNT(*) as total_tasks'),
                DB::raw("COUNT(*) FILTER (WHERE status = 'Done') as completed_tasks")
            )
            ->groupBy('project_id');

        $memberStats = DB::table('related_to')
            ->select('project_id', DB::raw('COUNT(*) as members'))
            ->groupBy('project_id');

        $projectsQuery = Project::query()
            ->join('related_to as membership', function ($join) use ($user) {
                $join->on('membership.project_id', '=', 'project.project_id')
                     ->where('membership.user_id', $user->user_id);
            })
            ->leftJoinSub($taskStats, 'task_stats', 'task_stats.project_id', '=', 'project.project_id')
            ->leftJoinSub($memberStats, 'member_stats', 'member_stats.project_id', '=', 'project.project_id')
            ->select(
                'project.project_id',
                'project.name',
                'project.description',
                'project.is_archived',
                'project.created_at',
                DB::raw('COALESCE(task_stats.total_tasks, 0) as total_tasks'),
                DB::raw('COALESCE(task_stats.completed_tasks, 0) as completed_tasks'),
                DB::raw('COALESCE(member_stats.members, 0) as members')
            );

        if ($search) {
            $projectsQuery->where(function ($query) use ($search) {
                $query->where('project.name', 'ilike', "%{$search}%")
                      ->orWhere('project.description', 'ilike', "%{$search}%");
            });
        }

        $sortMap = [
            'recent' => ['project.created_at', 'desc'],
            'oldest' => ['project.created_at', 'asc'],
            'progress' => [DB::raw('COALESCE(task_stats.completed_tasks::float / NULLIF(task_stats.total_tasks, 0), 0)'), 'desc'],
        ];

        $sortColumn = $sortMap[$sort][0] ?? $sortMap['recent'][0];
        $sortDirection = $sortMap[$sort][1] ?? $sortMap['recent'][1];

        $projects = $projectsQuery
            ->orderBy($sortColumn, $sortDirection)
            ->get()
            ->filter(function ($project) use ($statusFilter) {
                if (! $statusFilter || $statusFilter === 'all') {
                    return true;
                }

                $progress = $project->total_tasks > 0
                    ? round(($project->completed_tasks / $project->total_tasks) * 100)
                    : 0;

                $status = $project->is_archived || $progress === 100
                    ? 'completed'
                    : ($project->completed_tasks > 0 ? 'in-progress' : 'planning');

                return $status === $statusFilter;
            })
            ->map(function ($project) {
                $images = [
                    'https://images.unsplash.com/photo-1523475472560-d2df97ec485c?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1472851294608-062f824d29cc?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1480694313141-fce5e697ee25?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=900&q=80',
                ];

                $progress = $project->total_tasks > 0
                    ? round(($project->completed_tasks / $project->total_tasks) * 100)
                    : 0;

                $status = $project->is_archived || $progress === 100
                    ? 'Completed'
                    : ($project->completed_tasks > 0 ? 'In Progress' : 'Planning');

                return [
                    'name' => $project->name,
                    'description' => $project->description,
                    'progress' => $progress,
                    'status' => $status,
                    'date' => $project->created_at
                        ? Carbon::parse($project->created_at)->format('M d, Y')
                        : '',
                    'members' => $project->members,
                    'image' => $images[$project->project_id % count($images)],
                ];
            });

        return view('pages.projects', [
            'user' => $user,
            'projects' => $projects,
            'filters' => [
                'search' => $search ?? '',
                'status' => $statusFilter,
                'sort' => $sort,
            ],
        ]);
    }

    public function create()
    {
        abort_unless(Auth::check(), 403);

        return view('pages.project-create', [
            'user' => Auth::user(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(Auth::check(), 403);

        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'due_at' => ['nullable', 'date'],
            'members' => ['nullable', 'string'],
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'is_archived' => false,
            'created_at' => now()->toDateString(),
            'notification_id' => null,
        ]);

        DB::table('regular_user')->updateOrInsert(
            ['user_id' => $user->user_id],
            ['profile_pic' => null, 'notification_id' => null]
        );

        DB::table('related_to')->insert([
            'user_id' => $user->user_id,
            'project_id' => $project->project_id,
            'user_role' => 'normal',
            'is_favorite' => false,
        ]);

        return redirect()
            ->route('projects')
            ->with('success', 'Projeto criado com sucesso.');
    }
}
