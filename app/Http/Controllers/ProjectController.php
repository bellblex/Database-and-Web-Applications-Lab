<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; 

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->user();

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

        $membershipSub = DB::table('related_to')
            ->where('user_id', $user->user_id)
            ->select('project_id', 'user_role');

        $projectsQuery = Project::query()
            ->joinSub($membershipSub, 'membership', function ($join) {
                $join->on('membership.project_id', '=', 'project.project_id');
            })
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
                if ($statusFilter === 'all') return true;

                $progress = $project->total_tasks > 0
                    ? round(($project->completed_tasks / $project->total_tasks) * 100)
                    : 0;

                $status = $project->is_archived || $progress === 100
                    ? 'completed'
                    : ($project->completed_tasks > 0 ? 'in-progress' : 'planning');

                return $status === $statusFilter;
            })
            ->map(function ($project) {

                $progress = $project->total_tasks > 0
                    ? round(($project->completed_tasks / $project->total_tasks) * 100)
                    : 0;

                $status = $project->is_archived || $progress === 100
                    ? 'Completed'
                    : ($project->completed_tasks > 0 ? 'In Progress' : 'Planning');

                return [
                    'id' => $project->project_id,
                    'name' => $project->name,
                    'description' => $project->description,
                    'progress' => $progress,
                    'status' => $status,
                    'date' => $project->created_at
                        ? Carbon::parse($project->created_at)->format('M d, Y')
                        : '',
                    'members' => $project->members,
                    'is_coordinator' => $project->user_role === 'coordinator',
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

    public function show(Project $project)
{
    $user = $this->user();
    $this->authorizeMembership($project->project_id, $user->user_id);

    /** Get user role */
    $userRole = $project->users()
        ->where('users.user_id', $user->user_id)
        ->first()
        ->pivot
        ->user_role;

    /** Load ALL tasks once */
    $allTasks = $project->tasks()
        ->with(['responsible', 'assignee'])
        ->latest()
        ->get()
        ->map(fn($t) => $t->toArrayForProject($user));

    /** Initialize lists */
    $myTasks = collect();
    $responsibleTasks = collect();

    /** Only members (not coordinators) get special lists */
    if ($userRole !== 'coordinator') {
        $myTasks = $allTasks->where('assignee_id', $user->user_id);
        $responsibleTasks = $allTasks->where('task_responsible_id', $user->user_id);
    }

    /** Stats + summary */
    $project->load(['tasks']);
    $summary = $project->computeSummary();

    $members = $project->topMembers();

    $stats = [
        'tasks_total' => $allTasks->count(),
        'tasks_done' => $allTasks->where('status', 'Done')->count(),
        'tasks_active' => $allTasks->where('status', '!=', 'Done')->count(),
    ];

    return view('pages.project', [
        'user' => $user,
        'project' => $project,

        // 👉 Pass the grouped tasks
        'allTasks' => $allTasks,
        'myTasks' => $myTasks,
        'responsibleTasks' => $responsibleTasks,

        'members' => $members,
        'stats' => $stats,
        'summary' => $summary,
        'userRole' => $userRole,
    ]);
}




    public function create()
    {
        return view('pages.project_create', [
            'user' => $this->user(),
        ]);
    }

   public function store(Request $request)
{
    $user = $this->user();

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:80'],
        'description' => ['required', 'string', 'max:256'],
        'members' => ['nullable', 'string'], // JSON array vindo do input hidden
    ]);

    // 1. Criar o projeto
    $project = Project::create([
        'name' => $validated['name'],
        'description' => $validated['description'],
        'is_archived' => false,
        'created_at' => now()->toDateString(),
        'notification_id' => null,
    ]);

    // 2. Garantir regular_user existe
    DB::table('regular_user')->updateOrInsert(
        ['user_id' => $user->user_id],
        ['profile_pic' => null, 'notification_id' => null]
    );

    // 3. Adicionar o criador como coordenador
    DB::table('related_to')->insert([
        'user_id' => $user->user_id,
        'project_id' => $project->project_id,
        'user_role' => 'coordinator',
        'is_favorite' => false,
    ]);

    // 4. Processar membros da lista
    $members = json_decode($validated['members'], true);

    if (is_array($members)) {
        foreach ($members as $email) {

            // Verificar se existe esse utilizador
            $memberUser = DB::table('users')->where('email', $email)->first();

            if ($memberUser) {
                // Adicionar como membro normal
                DB::table('related_to')->updateOrInsert(
                    [
                        'user_id' => $memberUser->user_id,
                        'project_id' => $project->project_id,
                    ],
                    [
                        'user_role' => 'normal',
                        'is_favorite' => false,
                    ]
                );
            }
        }
    }

    return redirect()
        ->route('projects.show', $project)
        ->with('success', 'Projeto criado com sucesso.');
}

}
