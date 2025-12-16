<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;
use App\Models\Project;
use App\Models\BlockUser;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $this->user();
        $activeTab = $request->query('tab', 'projects');

        // -----------------------------
        // STATISTICS USING ELOQUENT
        // -----------------------------
        $stats = [
            'total_projects'      => Project::count(),
            'active_projects'     => Project::where('is_archived', false)->whereDoesntHave('suspensionEntries')->count(),
            'archived_projects'   => Project::where('is_archived', true)->count(),
            'suspended_projects'  => Project::whereHas('suspensionEntries')->count(),
            'total_users'         => User::count(),
            'admin_users'         => Admin::count(),
            'blocked_users'       => BlockUser::count(),
            'total_tasks'         => Task::count(),
            'completed_tasks'     => Task::where('status', 'Done')->count(),
        ];

        $projects = Project::withTaskStats()
            ->withMemberCount()
            ->with('latestSuspension')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($project) => [
                'id'          => $project->project_id,
                'name'        => $project->name,
                'status'      => $project->status_label,
                'progress'    => $project->progress,
                'members'     => $project->members,
                'created_at'  => $project->formatted_date,
                'is_archived' => (bool) $project->is_archived,
                'is_suspended'=> $project->isSuspended(),
                'suspension_reason' => $project->suspensionReason(),
            ])
            ->toArray();

        // -----------------------------
        // USER LIST WITH ADMIN FLAG
        // -----------------------------
        $users = User::with(['adminEntry', 'latestBlock'])
            ->orderBy('username')
            ->get()
            ->map(fn($u) => [
                'id'       => $u->user_id,
                'username' => $u->username,
                'email'    => $u->email,
                'is_admin' => $u->isAdmin(),
                'blocked'  => $u->isBlocked(),
                'block_reason' => $u->activeBlockReason(),
            ])
            ->toArray();

        return view('pages.admin_dashboard', [
            'user'  => $user,
            'stats' => $stats,
            'users' => $users,
            'projects' => $projects,
            'activeTab' => $activeTab,
        ]);
    }

    // ============================================================
    // UPDATE USER (USERNAME, EMAIL, ADMIN ROLE)
    // ============================================================
    public function update(Request $request)
    {
        $admin = $this->user();

        $user = User::findOrFail($request->id);

        // -----------------------------
        // UPDATE BASIC USER FIELDS
        // -----------------------------
        $user->update([
            'username' => $request->username,
            'email'    => $request->email,
        ]);

        // -----------------------------
        // UPDATE ADMIN ROLE USING ELOQUENT
        // -----------------------------
        $requestedAdmin = filter_var($request->is_admin, FILTER_VALIDATE_BOOLEAN);

        if ($requestedAdmin) {
            $user->makeAdmin();
        } else {
            $user->removeAdmin();
        }
        
        return response()->json([
            'success'  => true,
            'is_admin' => $user->isAdmin(),
        ]);
    }

    // ============================================================
    // BLOCK / UNBLOCK USER
    // ============================================================
    public function block(Request $request, User $user)
    {
        $admin = $this->user();

        abort_unless($admin->isAdmin(), 403);

        if ($user->isBlocked()) {
            return response()->json([
                'success' => false,
                'message' => 'User is already blocked.',
            ], 400);
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:250'],
        ]);

        $block = BlockUser::create([
            'reason'       => $validated['reason'],
            'blocked_at'   => now(),
            'unblocked_at' => now(),
            'admin_id'     => $admin->user_id,
            'user_id'      => $user->user_id,
        ]);

        return response()->json([
            'success'      => true,
            'blocked'      => true,
            'block_reason' => $block->reason,
            'blocked_at'   => $block->blocked_at,
        ]);
    }

    public function unblock(User $user)
    {
        $admin = $this->user();

        abort_unless($admin->isAdmin(), 403);

        $block = $user->latestBlock()->first();

        if (!$block) {
            return response()->json([
                'success' => false,
                'message' => 'User is not blocked.',
            ], 400);
        }

        $block->delete();

        return response()->json([
            'success'      => true,
            'blocked'      => false,
            'block_reason' => null,
            'blocked_at'   => null,
        ]);
    }

    // ============================================================
    // DELETE USER (non-admin only)
    // ============================================================
    public function destroy(User $user)
    {
        $admin = $this->user();
        abort_unless($admin->isAdmin(), 403);

        if ($user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível eliminar outro administrador.',
            ], 400);
        }

        DB::transaction(function () use ($user) {
            // Manually anonymize to avoid duplicate email constraint from procedure
            DB::table('commentary')->where('user_id', $user->user_id)->update(['user_id' => null]);
            DB::table('thread')->where('user_id', $user->user_id)->update([
                'user_id' => null,
                'message_' => '[removed]',
            ]);
            DB::table('task')
                ->where(function ($q) use ($user) {
                    $q->where('task_responsible_id', $user->user_id)
                      ->orWhere('assignee_id', $user->user_id);
                })
                ->update([
                    'task_responsible_id' => null,
                    'assignee_id' => null,
                ]);

            // Remove project memberships
            $user->projects()->detach();

            // Remove block history for this user
            $user->blockEntries()->delete();

            // Remove admin record if any stray exists
            $user->removeAdmin();

            // Force unique email/username to avoid collisions on repeated deletes
            $uniqueSuffix = '-deleted-' . $user->user_id . '-' . now()->timestamp;
            $user->update([
                'email'    => 'anonymous+' . $user->user_id . '@example.invalid',
                'username' => 'Anonymous' . $uniqueSuffix,
                'password' => Hash::make(Str::random(40)),
            ]);
        });

        return response()->json([
            'success' => true,
            'deleted' => true,
        ]);
    }
}
