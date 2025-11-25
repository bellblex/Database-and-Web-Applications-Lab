<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    // ============================================================
    // LIST PROJECTS 
    // ============================================================
    public function index(Request $request)
    {
        // We still need the user object for the view,
        // but for IDs we use the helper userId()
        $user   = $this->user();
        $userId = $this->userId();

        // Filters
        $search       = $request->input('search');
        $statusFilter = $request->input('status', 'all');
        $sort         = $request->input('sort', 'recent');

        // -----------------------
        // Query: Task statistics
        // -----------------------
        $taskStats = DB::table('task')
            ->select(
                'project_id',
                DB::raw('COUNT(*) as total_tasks'),
                DB::raw("COUNT(*) FILTER (WHERE status = 'Done') as completed_tasks")
            )
            ->groupBy('project_id');

        // -----------------------
        // Query: Member statistics
        // -----------------------
        $memberStats = DB::table('related_to')
            ->select('project_id', DB::raw('COUNT(*) as members'))
            ->groupBy('project_id');

        // -----------------------
        // Query: User membership
        // -----------------------
        $membershipSub = DB::table('related_to')
            ->where('user_id', $userId)
            ->select('project_id', 'user_role');

        // -----------------------
        // Base project query
        // -----------------------
        $projectsQuery = Project::query()
            ->joinSub($membershipSub, 'membership', fn ($join) =>
                $join->on('membership.project_id', '=', 'project.project_id')
            )
            ->leftJoinSub($taskStats, 'task_stats', 'task_stats.project_id', '=', 'project.project_id')
            ->leftJoinSub($memberStats, 'member_stats', 'member_stats.project_id', '=', 'project.project_id')
            ->select(
                'project.project_id',
                'project.name',
                'project.description',
                'project.is_archived',
                'project.created_at',
                DB::raw('membership.user_role AS user_role'),
                DB::raw('COALESCE(task_stats.total_tasks, 0) as total_tasks'),
                DB::raw('COALESCE(task_stats.completed_tasks, 0) as completed_tasks'),
                DB::raw('COALESCE(member_stats.members, 0) as members')
            );

        // -----------------------
        // Search filter
        // -----------------------
        if ($search) {
            $projectsQuery->where(function ($q) use ($search) {
                $q->where('project.name', 'ilike', "%{$search}%")
                  ->orWhere('project.description', 'ilike', "%{$search}%");
            });
        }

        // -----------------------
        // Sorting options
        // -----------------------
        $sortMap = [
            'recent'   => ['project.created_at', 'desc'],
            'oldest'   => ['project.created_at', 'asc'],
            'progress' => [DB::raw('COALESCE(task_stats.completed_tasks::float / NULLIF(task_stats.total_tasks, 0), 0)'), 'desc'],
        ];

        // (keeps same behavior: assumes $sort is one of the keys)
        $projects = $projectsQuery
            ->orderBy($sortMap[$sort][0], $sortMap[$sort][1])
            ->get()
            ->filter(function ($p) use ($statusFilter) {

                // progress %
                $progress = $p->total_tasks > 0
                    ? round(($p->completed_tasks / $p->total_tasks) * 100)
                    : 0;

                // derive "status"
                $status = $p->is_archived || $progress === 100
                    ? 'completed'
                    : ($p->completed_tasks > 0 ? 'in-progress' : 'planning');

                return $statusFilter === 'all' || $status === $statusFilter;
            })
            ->map(function ($p) {

                $progress = $p->total_tasks > 0
                    ? round(($p->completed_tasks / $p->total_tasks) * 100)
                    : 0;

                return [
                    'id'             => $p->project_id,
                    'name'           => $p->name,
                    'description'    => $p->description,
                    'progress'       => $progress,
                    'status'         => $p->is_archived || $progress === 100 ? 'Completed'
                                        : ($p->completed_tasks > 0 ? 'In Progress' : 'Planning'),
                    'date'           => $p->created_at
                                        ? Carbon::parse($p->created_at)->format('M d, Y')
                                        : '',
                    'members'        => $p->members,
                    'is_coordinator' => $p->user_role === 'coordinator',
                ];
            });

        return view('pages.projects', [
            'user'     => $user,
            'projects' => $projects,
            'filters'  => [
                'search' => $search ?? '',
                'status' => $statusFilter,
                'sort'   => $sort,
            ],
        ]);
    }

    // ============================================================
    // SHOW INDIVIDUAL PROJECT PAGE
    // ============================================================
    public function show(Project $project)
    {
        $user   = $this->user();
        $userId = $this->userId();

        // Membership check via helper
        $this->ensureProjectMembership($project);

        // User role inside project
        $userRole = $project->roleOf($userId);

        // Load all tasks
        $allTasks = $project->tasks()
            ->with(['responsible', 'assignee'])
            ->latest()
            ->get()
            ->map(fn ($t) => $t->toArrayForProject($user));

        // Role-specific lists
        $myTasks = $userRole !== 'coordinator'
            ? $allTasks->where('assignee_id', $userId)
            : collect();

        $responsibleTasks = $userRole !== 'coordinator'
            ? $allTasks->where('task_responsible_id', $userId)
            : collect();

        // Summary & members
        $summary = $project->computeSummary();
        $members = $project->topMembers();

        return view('pages.project_overview', compact(
            'user',
            'project',
            'allTasks',
            'myTasks',
            'responsibleTasks',
            'members',
            'summary',
            'userRole'
        ));
    }

    // ============================================================
    // STORE NEW PROJECT
    // ============================================================
    public function store(Request $request)
    {
        $userId = $this->userId();

        // Validate basic fields
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'members'     => ['nullable', 'string'],
        ]);

        // Create project
        $project = Project::create([
            'name'             => $validated['name'],
            'description'      => $validated['description'],
            'is_archived'      => false,
            'created_at'       => now()->toDateString(),
            'notification_id'  => null,
        ]);

        // Ensure user exists in regular_user table
        DB::table('regular_user')->updateOrInsert(
            ['user_id' => $userId],
            ['profile_pic' => null, 'notification_id' => null]
        );

        // Add project creator as coordinator
        DB::table('related_to')->insert([
            'user_id'     => $userId,
            'project_id'  => $project->project_id,
            'user_role'   => 'coordinator',
            'is_favorite' => false,
        ]);

        // Add extra members from JSON hidden field using jsonArray() helper
        $members = $this->jsonArray($validated['members'] ?? null);

        foreach ($members as $email) {
            $userRow = DB::table('users')->where('email', $email)->first();

            if ($userRow) {
                DB::table('related_to')->updateOrInsert(
                    [
                        'user_id'    => $userRow->user_id,
                        'project_id' => $project->project_id,
                    ],
                    [
                        'user_role'  => 'normal',
                        'is_favorite'=> false,
                    ]
                );
            }
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Projeto criado com sucesso.');
    }
}
