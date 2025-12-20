<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use App\Mail\ProjectInvitation;

class ProjectController extends Controller
{
    // ============================================================
    // LIST PROJECTS 
    // ============================================================
    public function index(Request $request)
    {
        $user   = $this->user();
        $userId = $this->userId();
        
        $search       = $request->input('search');
        $statusFilter = $request->input('status', 'all');
        $sort         = $request->input('sort', 'recent');
        
        $projectsQuery = Project::query()
            ->forUser($userId)
            ->active()
            ->withTaskStats()
            ->withMemberCount()
            ->withUserPivotFor($userId);  

        // === SEARCH ===
        if ($search) {
            $projectsQuery->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%$search%")
                  ->orWhere('description', 'ILIKE', "%$search%");
            });
        }

        // === SORTING ===
        $sortMap = [
            'recent'   => ['created_at', 'desc'],
            'oldest'   => ['created_at', 'asc'],
            'progress' => ['completed_tasks', 'desc'],
        ];

        [$column, $direction] = $sortMap[$sort];
        $projectsQuery->orderBy($column, $direction);

        $projects = $projectsQuery->get()->map(fn($p) => [
            'id'             => $p->project_id,
            'name'           => $p->name,
            'description'    => $p->description,
            'progress'       => $p->progress,
            'status'         => $p->status_label,
            'date'           => $p->formatted_date,
            'members'        => $p->members,
            'is_coordinator' => $p->isCoordinatorFor($userId),
            'is_favorite'    => $p->users->first()?->pivot?->is_favorite ?? false,
            'is_archived'    => (bool) $p->is_archived,
        ]);

        // === STATUS FILTER ===
        if ($statusFilter !== 'all') {
            $projects = $projects->filter(fn($p) =>
                strtolower($p['status']) === strtolower($statusFilter)
            );
        }

        return view('pages.projects_list', [
            'user'     => $user,
            'projects' => $projects,
            'filters'  => compact('search', 'statusFilter', 'sort'),
            'archivedView' => false,
        ]);
    }

    // ============================================================
    // LIST ARCHIVED PROJECTS
    // ============================================================
    public function archived(Request $request)
    {
        $user   = $this->user();
        $userId = $this->userId();

        $search = $request->input('search');
        $sort   = $request->input('sort', 'recent');

        $projectsQuery = Project::query()
            ->forUser($userId)
            ->archived()
            ->withTaskStats()
            ->withMemberCount()
            ->withUserPivotFor($userId);

        if ($search) {
            $projectsQuery->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%$search%")
                  ->orWhere('description', 'ILIKE', "%$search%");
            });
        }

        $sortMap = [
            'recent'   => ['created_at', 'desc'],
            'oldest'   => ['created_at', 'asc'],
            'progress' => ['completed_tasks', 'desc'],
        ];
        [$column, $direction] = $sortMap[$sort];
        $projectsQuery->orderBy($column, $direction);

        $projects = $projectsQuery->get()->map(fn($p) => [
            'id'             => $p->project_id,
            'name'           => $p->name,
            'description'    => $p->description,
            'progress'       => $p->progress,
            'status'         => $p->status_label,
            'date'           => $p->formatted_date,
            'members'        => $p->members,
            'is_coordinator' => $p->isCoordinatorFor($userId),
            'is_favorite'    => $p->users->first()?->pivot?->is_favorite ?? false,
            'is_archived'    => (bool) $p->is_archived,
        ]);

        return view('pages.projects_list', [
            'user'     => $user,
            'projects' => $projects,
            'filters'  => [
                'search' => $search,
                'statusFilter' => 'archived',
                'sort'   => $sort,
            ],
            'archivedView' => true,
        ]);
    }

    // ============================================================
    // INDIVIDUAL PROJECT PAGE
    // ============================================================
    public function show(Project $project)
    {
        $user   = $this->user();
        $userId = $this->userId();

        $this->ensureProjectMembership($project);

        $userRole = $project->roleOf($userId);

        $allTasks = $project->tasks()
            ->with(['responsible', 'assignee'])
            ->latest()
            ->get()
            ->map(fn($t) => $t->toArrayForProject($user));

        return view('pages.individual_project', [
            'user'             => $user,
            'project'          => $project,
            'allTasks'         => $allTasks,
            'myTasks'          => $userRole !== 'coordinator'
                                    ? $allTasks->where('assignee_id', $userId)
                                    : collect(),
            'responsibleTasks' => $userRole !== 'coordinator'
                                    ? $allTasks->where('task_responsible_id', $userId)
                                    : collect(),
            'members'          => $project->topMembers(),
            'summary'          => $project->computeSummary(),
            'userRole'         => $userRole,
        ]);
    }

    // ============================================================
    // ARCHIVE PROJECT (COORDINATOR ONLY)
    // ============================================================
    public function archive(Project $project)
    {
        $this->ensureProjectMembership($project);

        if (!$project->isCoordinatorFor($this->userId())) {
            abort(403);
        }

        $project->update([
            'is_archived' => true,
        ]);

        return back()->with('success', 'Projeto arquivado.');
    }

    public function unarchive(Project $project)
    {
        $this->ensureProjectMembership($project);

        if (!$project->isCoordinatorFor($this->userId())) {
            abort(403);
        }

        $project->update([
            'is_archived' => false,
        ]);

        return back()->with('success', 'Projeto desarquivado.');
    }


    public function members(Project $project)
    {
        $this->ensureProjectMembership($project);

        $user = $this->user();
        $summary = $project->computeSummary();

        $members = $project->sortedMembers();

        $userRole = $project->roleOf($this->userId());

        return view('pages.project_members', [
            'user'      => $user,
            'project'   => $project,
            'members'   => $members,
            'summary'   => $summary,
            'userRole'  => $userRole
        ]);
    }

    public function removeMember(Project $project, User $user)
    {
        $this->ensureProjectMembership($project);

        $currentUserId = $this->userId();
        if ($user->user_id == $currentUserId) {
            return back()->with('error', 'Não podes remover-te do projeto.');
        }
        $this->authorize('update',$project);
/*         if ($project->roleOf($this->userId()) !== 'coordinator') {
            abort(403);
        } */
         

        // -----------------------------------------------------
        // UNASSIGN tasks onde a pessoa era responsável / assignee
        // -----------------------------------------------------
        $project->tasks()
            ->where(function ($q) use ($user) {
                $q->where('task_responsible_id', $user->user_id)
                ->orWhere('assignee_id', $user->user_id);
            })
            ->get()
            ->each(function ($task) {
                $task->task_responsible_id = null;
                $task->assignee_id = null;
                $task->save();
            });

        // -----------------------------------------------------
        // REMOVER membro do projeto
        // -----------------------------------------------------
        $project->users()->detach($user->user_id);

        return redirect()
            ->route('projects.members', $project)
            ->with('success', 'Membro removido e tarefas foram desatribuídas.');
    }

    public function addMembers(Request $request, Project $project)
    {
        $this->ensureProjectMembership($project);
        $this->authorize('update',$project);
/*         if ($project->roleOf($this->userId()) !== 'coordinator') {
            abort(403);
        } */

        // Lista de emails (string JSON) vindo do formulário
        $emails = json_decode($request->members, true) ?? [];

        foreach ($emails as $email) {
            // Se já existe utilizador com este email
            $user = User::where('email', $email)->first();
            if ($user) {
                // Já existe na plataforma: envia notificação para aceitar/rejeitar
                if ($project->hasMember($user->user_id)) {
                    continue;
                }

                // Cria notificação interna
                $notification = Notification::create([
                    'title'       => 'Convite para projeto',
                    'message_'    => '',
                    'created_at'  => now(),
                    'receiver_id' => $user->user_id,
                    'is_read'     => false,
                ]);

                // Guarda um payload JSON compacto; os links são gerados na view
                $payload = json_encode([
                    't'   => 'invite',
                    's'   => $this->user()->username,   // sender
                    'pn'  => $project->name,            // project name
                    'pid' => $project->project_id,      // project id
                ]);

                $notification->update([
                    'message_' => substr($payload, 0, 248),
                ]);
            } else {
                // Não existe conta: gera link assinado de 3 dias e envia email
                $inviteLink = URL::temporarySignedRoute(
                    'invites.accept',
                    now()->addDays(3),
                    [
                        'project' => $project->project_id,
                        'email'   => $email,
                    ]
                );

                Mail::to($email)->send(new ProjectInvitation(
                    $project->name,
                    $this->user()->username,
                    $inviteLink
                ));
            }
            
        }

        return back()->with('success', 'Membros adicionados ao projeto.');
    }

    public function promoteMember(Project $project, User $user)
    {
        $this->ensureProjectMembership($project);

        $currentUserId = $this->userId();

        // Only coordinators can promote
        $this->authorize('update',$project);
/*         if ($project->roleOf($currentUserId) !== 'coordinator') {
            abort(403);
        } */

        // Cannot promote yourself
        if ($user->user_id == $currentUserId) {
            return back()->with('error', 'Não podes promover-te.');
        }

        // Demote current coordinator to normal
        $project->users()->updateExistingPivot($currentUserId, [
            'user_role' => 'normal'
        ]);

        // Promote target user
        $project->users()->updateExistingPivot($user->user_id, [
            'user_role' => 'coordinator'
        ]);
        

        $project->notifyCoordinatorChange();

        return redirect()
            ->route('projects.members', $project)
            ->with('success', "{$user->username} agora é o coordenador do projeto.");
    }

    // ============================================================
    // RESPONDER A CONVITES (UTILIZADOR JÁ EXISTENTE)
    // ============================================================
    public function acceptInvite(Request $request)
    {
        // Link tem de ser assinado e válido
        abort_unless($request->hasValidSignature(), 401);
        $user = $this->user();

        // Segurança: o link tem o id do utilizador destino
        if ((int) $request->query('u') !== $user->user_id) {
            abort(403);
        }

        // Projeto a que se refere o convite
        $project = Project::findOrFail((int) $request->query('p'));

        // Se ainda não é membro, adiciona como normal
        if (!$project->hasMember($user->user_id)) {
            $project->users()->syncWithoutDetaching([
                $user->user_id => [
                    'user_role'  => 'normal',
                    'is_favorite'=> false,
                ]
            ]);
        }

        if ($notificationId = $request->query('n')) {
            Notification::where('notification_id', $notificationId)
                ->where('receiver_id', $user->user_id)
                ->update(['is_read' => true]);
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Convite aceite. Já fazes parte do projeto.');
    }

    public function rejectInvite(Request $request)
    {
        // Link tem de ser assinado e válido
        abort_unless($request->hasValidSignature(), 401);
        $user = $this->user();

        // Segurança: confirma se o link corresponde ao utilizador autenticado
        if ((int) $request->query('u') !== $user->user_id) {
            abort(403);
        }

        // Projeto a que se refere o convite
        $project = Project::findOrFail((int) $request->query('p'));

        // Marca notificação como lida, se existir
        if ($notificationId = $request->query('n')) {
            Notification::where('notification_id', $notificationId)
                ->where('receiver_id', $user->user_id)
                ->update(['is_read' => true]);
        }

        return redirect()
            ->route('notifications')
            ->with('success', 'Convite rejeitado.');
    }

    // ============================================================
    // CREATE PROJECT
    // ============================================================
    public function store(Request $request)
    {
        $user   = $this->user();
        $userId = $this->userId();
        $this->authorize('create',Project::class);
        $user->makeRegularUser();
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'members'     => ['nullable', 'string'],
        ]);

        $project = Project::create([
            'name'        => $validated['name'],
            'description' => $validated['description'],
            'is_archived' => false,
        ]);

        $project->users()->attach($userId, [
            'user_role'   => 'coordinator',
            'is_favorite' => false,
        ]);

        // Add members
        $members = $this->jsonArray($validated['members'] ?? '[]');

        foreach ($members as $email) {
            $member = User::where('email', $email)->first();
            if (!$member) continue;
            $member->makeRegularUser();
            $project->users()->syncWithoutDetaching([
                $member->user_id => [
                    'user_role'   => 'normal',
                    'is_favorite' => false,
                ],
            ]);
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Projeto criado com sucesso.');
    }

    public function settings(Project $project)
    {
        $this->ensureProjectMembership($project);

        $user = $this->user();
        $userRole = $project->roleOf($this->userId());
        $this->authorize('update',$project);//IDK
/*         if ($userRole !== 'coordinator') {
            abort(403);
        } */

        return view('pages.edit_project', [
            'user' => $user,
            'project' => $project,
        ]);
    }
    public function updateSettings(Request $request, Project $project)
    {
        $this->ensureProjectMembership($project);
        $this->authorize('update',$project);
     
/*         if ($project->roleOf($this->userId()) !== 'coordinator') {
            abort(403);
        } */

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.settings', $project)
            ->with('success', 'Configurações do projeto atualizadas com sucesso!');
    }

    public function toggleFavorite(Project $project)
    {
        $userId = $this->userId();

        $relation = $project->users()->where('users.user_id', $userId)->first();
        $this->authorize('view',$project);
/*         if (!$relation) {
            return response()->json(['error' => 'Not in project'], 403);
        } */

        $current = $relation->pivot->is_favorite;

        $project->users()->updateExistingPivot($userId, [
            'is_favorite' => !$current
        ]);

        return response()->json([
            'success' => true,
            'is_favorite' => !$current
        ]);
    }

    
}
