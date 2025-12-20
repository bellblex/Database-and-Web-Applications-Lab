<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Mail\ProjectInvitationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Events\NotificationEvent;
use App\Policies\ProjectPolicy;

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
                ->leftJoin('related_to as rt', function ($join) use ($userId) {
                    $join->on('rt.project_id', '=', 'project.project_id')
                        ->where('rt.user_id', $userId);
                })
                ->orderByRaw('COALESCE(rt.is_favorite, false) DESC')
                ->orderBy('project.created_at', 'desc')
                ->orderBy('project.project_id', 'desc')
                ->select('project.*');
        } elseif ($sort === 'oldest') {
            $projectsQuery
                ->orderBy('project.created_at', 'asc')
                ->orderBy('project.project_id', 'asc');
        } else {
            $projectsQuery
                ->orderBy('project.created_at', 'desc')
                ->orderBy('project.project_id', 'desc');
        }

        $projects = $projectsQuery->get()->map(fn ($p) => [
            'id'          => $p->project_id,
            'name'        => $p->name,
            'description' => $p->description,
            'progress'    => $p->progress,
            'date'        => $p->formatted_date,
            'members'     => $p->members,
            'is_favorite' => $p->users->first()?->pivot?->is_favorite ?? false,
            'is_coordinator' => $p->isCoordinatorFor($this->userId()),

        ]);

        if ($request->ajax()) {
            return $projects->map(fn ($project) =>
                view('partials.projects.project_card', ['project' => $project])->render()
            )->implode('');
        }

        return view('pages.projects_list', [
            'user'     => $user,
            'projects' => $projects,
            'archivedView' => false,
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
//redundante
        $this->ensureProjectMembership($project);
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


    public function members(Project $project)
    {
        $this->ensureProjectMembership($project);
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

        public function notifyInvitationReceived( $project_id,$userId): void {
            //$coordinatorId=$project->getCoordinatorId();

            DB::statement('CALL proc_tran02(?, ?)', [$project_id, $userId]);
            $notification = Notification::where('receiver_id', $userId)
                            ->latest('notification_id')
                            ->first();
            if($notification)
           { event(new NotificationEvent($notification));}

                
            
        }



    public function removeMember(Project $project, User $user)
    {
        $this->ensureProjectMembership($project);
        $this->authorize('update',$project);//Self remove
        $currentUserId = $this->userId();
        if ($user->user_id == $currentUserId && $project->roleOf($currentUserId)==='coordinator') {
            return back()->with('error', 'Não podes remover-te do projeto sendo coordenador.');
        }
        $this->authorize('update',$project);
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
        if($user->user_id == $currentUserId )return redirect()->route('home')->with('success', 'Membro removido e tarefas foram desatribuídas.');
        return redirect() 
            ->route('projects.members', $project)
            ->with('success', 'Membro removido e tarefas foram desatribuídas.');
    }

  public function inviteMember(Request $request, Project $project)
{
    $this->authorize('coordinatorPermission', $project);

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
            $this->notifyInvitationReceived($project->project_id, $user->user_id);

            // Assim é mais dinamico
            $mailData = [
                'receiver_name' => $user->username,
                'project_name' => $project->name,
                'accept_url' => route('invitations.accept', $invitation), 
            ];

            Mail::to($user->email)->send(new ProjectInvitationMail($mailData));

    return back()->with('success', 'Convite enviado com sucesso!');
}

    public function addMembers(Request $request, Project $project)
    {
        $this->ensureProjectMembership($project);
        $this->authorize('coordinatorPermission',$project);
/*         if ($project->roleOf($this->userId()) !== 'coordinator') {
            abort(403);
        } */

        $emails = json_decode($request->members, true) ?? [];

        foreach ($emails as $email) {
            $user = User::where('email', $email)->first();
            if (!$user) continue; //Talvez  se der redirect

            //$user->makeRegularUser();

            // Create invitation
            $invitation = Invitation::create([
                'sender_id' => $this->userId(),
                'receiver_id' => $user->user_id,
                'project_id' => $project->project_id,
                'is_accepted' => false,
            ]);
            $this->notifyInvitationReceived($project->project_id, $user->user_id);
        //     if ($user) {
        //         // Já existe na plataforma: envia notificação para aceitar/rejeitar
        //         if ($project->hasMember($user->user_id)) {
        //             continue;
        //         }

        //         $notification = Notification::create([
        //             'title'       => 'Convite para projeto',
        //             'message_'    => '',
        //             'created_at'  => now(),
        //             'receiver_id' => $user->user_id,
        //             'is_read'     => false,
        //         ]);

        //         // Guarda um payload JSON compacto; os links são gerados na view
        //         $payload = json_encode([
        //             't'   => 'invite',
        //             's'   => $this->user()->username,   // sender
        //             'pn'  => $project->name,            // project name
        //             'pid' => $project->project_id,      // project id
        //         ]);

        //         $notification->update([
        //             'message_' => substr($payload, 0, 248),
        //         ]);
        //     } else {
        //         $inviteLink = URL::temporarySignedRoute(
        //             'invites.accept',
        //             now()->addDays(3),
        //             [
        //                 'project' => $project->project_id,
        //                 'email'   => $email,
        //             ]
        //         );

        //         Mail::to($email)->send(new ProjectInvitation(
        //             $project->name,
        //             $this->user()->username,
        //             $inviteLink
        //         ));
        //     }
            
        // }

            // Assim é mais dinamico
/*             $mailData = [
                'receiver_name' => $user->username,
                'project_name' => $project->name,
                'accept_url' => route('invitations.accept', $invitation), 
            ];

            Mail::to($user->email)->send(new ProjectInvitationMail($mailData)); */
            }

        return back()->with('success', 'Todos os pedidos foram enviados!');}

    public function promoteMember(Project $project, User $user)
    {
        $this->ensureProjectMembership($project);
        $this->authorize('updateMembers',$project);

        $currentUserId = $this->userId();

        // Only coordinators can promote
        $this->authorize('coordinatorPermission',$project);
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
        abort_unless($request->hasValidSignature(), 401);
        $user = $this->user();

        if ((int) $request->query('u') !== $user->user_id) {
            abort(403);
        }

        $project = Project::findOrFail((int) $request->query('p'));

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
        abort_unless($request->hasValidSignature(), 401);
        $user = $this->user();

        if ((int) $request->query('u') !== $user->user_id) {
            abort(403);
        }

        $project = Project::findOrFail((int) $request->query('p'));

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
        
        $this->authorize('coordinatorPermission',$project);//IDK
/*         if ($userRole !== 'coordinator') {
            abort(403);
        } */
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
        $this->ensureProjectMembership($project);
        $this->authorize('coordinatorPermission',$project);
     
/*         if ($project->roleOf($this->userId()) !== 'coordinator') {
            abort(403);
        } */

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

    public function workload(Project $project){
            $this->ensureProjectMembership($project);
            $project->load('users', 'tasks');
    $workload = $project->users->map(function($user) use ($project) {
        $assignedTasks = $project->tasks->where('assignee_id', $user->user_id);
        $responsibleTasks = $project->tasks->where('task_responsible_id', $user->user_id);

        $totalTasks = $assignedTasks->count() + $responsibleTasks->count();
        //Isto é adição gira 
        $index = 0;
        foreach ($assignedTasks as $t) {
            $index += match($t->status) {
                'Untouched' => 1.5,
                'InProgress' => 1,
                'Done' => 0,
                default => 0,
            };
        }
        foreach ($responsibleTasks as $t) {
            $index += match($t->status) {
                'Untouched' => 0.5, //Ser responsavel é menos custoso do que ser quem as faz
                'InProgress' => 0.1,
                'Done' => 0,
                default => 0,
            };
        }

        return [
            'user' => $user->username,
            'assigned_count' => $assignedTasks->count(),
            'responsible_count' => $responsibleTasks->count(),
            'total_tasks' => $totalTasks,
            'workload_index' => $index,
        ];
    });

    return view('pages.project_analytics', [
        'project' => $project,
        'workload' => $workload,
    ]);
    }

    
}
