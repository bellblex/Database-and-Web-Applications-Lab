<?php

namespace App\Http\Controllers;


use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Mail\ProjectInvitationMail;
use Illuminate\Support\Facades\Mail;
use App\Policies\ProjectPolicy;
use App\Services\NotificationService;
use App\Http\Controllers\Mail\MailModel;

class ProjectController extends Controller
{
    // ============================================================
    // LIST PROJECTS 
    // ============================================================
    public function index(Request $request)
    {
        $user   = $this->user();
        $userId = $this->userId();

        $this->authorize('viewAny', Project::class);

        $sort   = $request->input('sort', 'newest');
        $search = $request->input('search', '');

        $projectsQuery = Project::query()
            ->forUser($userId)
            ->withTaskStats()
            ->withMemberCount()
            ->withUserPivotFor($userId);

    if ($sort === 'favorites') {
        $projectsQuery
            ->addSelect([
                'is_favorite' => Project::select('is_favorite')
                    ->from('related_to')
                    ->whereColumn('related_to.project_id', 'project.project_id')
                    ->where('related_to.user_id', $userId)
                    ->limit(1)
            ])
            ->orderByDesc('is_favorite')
            ->orderByDesc('created_at');
    }
    elseif ($sort === 'oldest') {
            $projectsQuery
                ->orderBy('project.created_at', 'asc')
                ->orderBy('project.project_id', 'asc');
        } else {
            $projectsQuery
                ->orderBy('project.created_at', 'desc')
                ->orderBy('project.project_id', 'desc');
        }

        $projects = $projectsQuery->get()->map(fn ($project) => [
            'id'          => $project->project_id,
            'name'        => $project->name,
            'description' => $project->description,
            'progress'    => $project->progress,
            'date'        => $project->formatted_date,
            'members'     => $project->members,
            'is_favorite' => $project->users->first()?->pivot?->is_favorite ?? false,
            'is_coordinator' => $project->isCoordinatorFor($this->userId()),
        ]);

        if ($request->ajax()) {
            return $projects->map(fn ($project) =>
                view('partials.projects.project_card', ['project' => $project])->render()
            )->implode('');
        }

        return view('pages.projects_list', [
            'user'     => $user,
            'projects' => $projects,
            'filters'  => [
                'sort'   => $sort,
                'search' => $search,
            ],
        ]);
    }



    // ============================================================
    // INDIVIDUAL PROJECT PAGE
    // ============================================================
    public function show(Project $project)
    {
        $user   = $this->user();
        $userId = $this->userId();
        
        $this->authorize('view',$project);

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
    // SEE ALL PROJECT MEMBERS
    // ============================================================

    public function members(Project $project)
    {
        $this->authorize('view',$project);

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
    // ============================================================
    // REMOVE PROJECT MEMBER'S INCLUDING SELF
    // ============================================================
public function removeMember(Project $project, User $user)
{
    // Autorização via Policy
    $this->authorize('update', [$project, $user]);

    $isSelfRemoval = $user->user_id === $this->userId();
    $role = $project->roleOf($user->user_id);
    $memberCount = $project->users()->count();

    // Coordenador só pode sair se for o único membro
    if ($role === 'coordinator' && $isSelfRemoval && $memberCount > 1) {
        return redirect()->back()
            ->with('error', 'Não podes sair do projeto porque és coordenador e há outros membros.');
    }
    //
    if ($isSelfRemoval) {
        $project->removeMember($user);
        return redirect()
            ->route('dashboard')
            ->with('success', 'Saíste do projeto.');
    }
    $this->authorize('removeMember', [$project, $user]);

    $project->removeMember($user);
    return redirect()
        ->route('projects.members', $project)
        ->with('success', 'Membro removido e tarefas foram desatribuídas.');
}

    // ============================================================
    // INVITE VIA EMAIL 
    // ============================================================
    public function inviteMember(Request $request, Project $project, NotificationService $notifications)
    {
        $this->authorize('invite', $project);


        $request->validate([
            'email' => ['required', 'email'],
        ]);
        $email = $request->email;
        $user = User::where('email', $email)->first();
                if (!$user) return; //Talvez  se der redirect

                //$user->makeRegularUser();

                // Create invitation
                $invitation = Invitation::create([
                    'sender_id' => $this->userId(),
                    'receiver_id' => $user->user_id,
                    'project_id' => $project->project_id,
                    'is_accepted' => false,
                ]);
                $notifications->notifyInvitationReceived($project->project_id, $user->user_id);

                // Assim é mais dinamico
                $mailData = [
                    'receiver_name' => $user->username,
                    'project_name' => $project->name,
                    'accept_url' => route('invitations.accept', $invitation), 
                ];

                Mail::to($user->email)->send(new ProjectInvitationMail($mailData));

        return back()->with('success', 'Convite enviado com sucesso!');
    }
    // ============================================================
    // ADD AFTER PROJECT IS CREATED
    // ============================================================

    public function addMembers(Request $request, Project $project, NotificationService $notifications)
    {
        $this->authorize('invite', $project);

        $emails = json_decode($request->members, true) ?? [];

        foreach ($emails as $email) {
            $user = User::where('email', $email)->first();
            if (!$user) continue; //Talvez  se der redirect

            // Create invitation
            $invitation = Invitation::create([
                'sender_id' => $this->userId(),
                'receiver_id' => $user->user_id,
                'project_id' => $project->project_id,
                'is_accepted' => false,
            ]);
            $notifications->notifyInvitationReceived($project->project_id, $user->user_id);

            // Assim é mais dinamico
/*             $mailData = [
                'receiver_name' => $user->username,
                'project_name' => $project->name,
                'accept_url' => route('invitations.accept', $invitation), 
            ];

            Mail::to($user->email)->send(new ProjectInvitationMail($mailData)); */
            }

        return back()->with('success', 'Todos os pedidos foram enviados!');
    }

    // ============================================================
    // PROMOTE USER TO COORDINATOR
    // ============================================================

    public function promoteMember(
        Project $project,
        User $user,
        NotificationService $notifications
    ) {
        $currentUserId = $this->userId();

        // Only coordinators can promote
        $this->authorize('promote', $project);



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
        
        
        $notifications->notifyCoordinatorChange($project);

        return redirect()
            ->route('projects.members', $project)
            ->with('success', "{$user->username} agora é o coordenador do projeto.");
    }

    // ============================================================
    // CREATE PROJECT
    // ============================================================
    public function store(Request $request,NotificationService $notifications)
    {
        $user   = $this->user();
        $userId = $this->userId();
        $this->authorize('create',Project::class);
       //$user->makeRegularUser();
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
            //$member->makeRegularUser();
/*             $project->users()->syncWithoutDetaching([
                $member->user_id => [
                    'user_role'   => 'normal',
                    'is_favorite' => false,
                ],
            ]); */
            $invitation = Invitation::create([
                'sender_id' => $this->userId(),
                'receiver_id' => $member->user_id,
                'project_id' => $project->project_id,
                'is_accepted' => false,
            ]);
            $notifications->notifyInvitationReceived($project->project_id, $member->user_id);
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Projeto criado com sucesso.');
    }

    public function settings(Project $project)
    {
        $user = $this->user();
        $userRole = $project->roleOf($this->userId());
        
        $this->authorize('coordinate',$project);

        return view('pages.edit_project', [
            'user' => $user,
            'project' => $project,
            'members' => $project->topMembers(),
            'userRole' => $userRole,
            'summary' => $project->computeSummary(),
        ]);
    }

    public function updateSettings(Request $request, Project $project)
    {
        $this->authorize('coordinate',$project);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:256'],
            'color'       => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],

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

        $current = $relation->pivot->is_favorite;

        $project->users()->updateExistingPivot($userId, [
            'is_favorite' => !$current
        ]);

        return response()->json([
            'success' => true,
            'is_favorite' => !$current
        ]);
    }

    public function workload(Project $project)
    {
        $this->authorize('view', $project);

        return view('pages.project_analytics', [
            'project' => $project,
            'workload' => $project->workload(),
        ]);
    }
}
