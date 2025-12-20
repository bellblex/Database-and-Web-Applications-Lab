<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Admin;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TaskThread;
use App\Models\SuspendProject;
use App\Models\BlockUser;
use App\Models\RegularUser;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        Gate::authorize('admin-access');
        $user = auth()->user();

        // Statistics
        $stats = [
            'total_projects'    => Project::count(),
            'active_projects'   => Project::active()->count(),
            'archived_projects' => Project::archived()->count(),
            'suspended_projects'=> Project::whereHas('suspensionEntries')->count(),
            'total_users'       => User::count(),
            'admin_users'       => User::whereHas('adminEntry')->count(),
            'blocked_users'     => User::whereHas('latestBlock')->count(),
            'total_tasks'       => Task::count(),
            'completed_tasks'   => Task::where('status', 'Done')->count(),
        ];

        // User list
        $users = User::with(['adminEntry', 'latestBlock'])
            ->orderBy('username')
            ->get()
            ->map(fn($u) => [
                'id'          => $u->user_id,
                'username'    => $u->username,
                'email'       => $u->email,
                'is_admin'    => $u->isAdmin(),
                'blocked'     => $u->isBlocked(),
                'block_reason'=> $u->activeBlockReason(),
            ])
            ->toArray();

        // Projects list for admin view
        $projects = Project::withTaskStats()
            ->withMemberCount()
            ->with('latestSuspension')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($p) => [
                'id'                => $p->project_id,
                'name'              => $p->name,
                'status'            => $p->status_label,
                'progress'          => $p->progress,
                'members'           => $p->members,
                'created_at'        => $p->created_at?->format('M d, Y'),
                'is_suspended'      => $p->isSuspended(),
                'suspension_reason' => $p->suspensionReason(),
                'is_archived'       => (bool) $p->is_archived,
            ])
            ->toArray();

        return view('pages.admin_dashboard', [
            'user'  => $user,
            'stats' => $stats,
            'users' => $users,
            'projects'   => $projects,
            'activeTab'  => $activeTab,
        ]);
    }
    // public function createNewUser(Request $request){
    //     $this->authorize('admin-access');
    // $info = $request->validate([
    //     'username' => 'required|string|max:250|unique:users,username',
    //     'email'    => 'required|email|max:250|unique:users,email',
    //     'password' => 'required|min:8',
    //     'isAdmin'  => 'nullable'
        
    // ]);

//     $user = new User([
//         'username' => $info['username'],
//         'email'    => $info['email'],
//         'password' => Hash::make($info['password']),
//     ]);
//     $user->save(); 


//     if ($request->boolean('isAdmin')) {
//         // Make sure makeAdmin uses existing user_id
//         $user->makeAdmin();
//     } else {
//         RegularUser::create([
//             'user_id'     => $user->user_id,
//             'profile_pic' => null,//We could add a pfp maybe
//         ]);
//     }

//     return redirect()->back()->with('success', 'Conta criada.');
// }
      
    


    // ============================================================
    // UPDATE USER (USERNAME, EMAIL, ADMIN ROLE)
    // ============================================================
    // public function update(Request $request)
    // {
    //     $admin = $this->user();

    //     $user = User::findOrFail($request->id);

    //     // -----------------------------
    //     // UPDATE BASIC USER FIELDS
    //     // -----------------------------
    //     $user->update([
    //         'username' => $request->username,
    //         'email'    => $request->email,
    //     ]);

    //     // -----------------------------
    //     // UPDATE ADMIN ROLE USING ELOQUENT
    //     // -----------------------------
    //     $requestedAdmin = filter_var($request->is_admin, FILTER_VALIDATE_BOOLEAN);

    //     if ($requestedAdmin) {
    //         $user->makeAdmin();
    //     } else {
    //         $user->removeAdmin();
    //     }
        
    //     return response()->json([
    //         'success'  => true,
    //         'is_admin' => $user->isAdmin(),
    //     ]);
    // }



    // Update user fields + admin role
    public function update(Request $request)
    {
        $this->authorize('admin-access');

        $admin = $this->user();
        $user = User::findOrFail($request->id);

        $user->update([
            'username' => $request->username,
            'email'    => $request->email,
        ]);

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

    // Block user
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

    // Unblock user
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

    // Delete user (non-admin)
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

        $connection = $user->getConnection();
        $connectionName = $user->getConnectionName();

        $connection->transaction(function () use ($user, $connectionName) {
            TaskComment::on($connectionName)->where('user_id', $user->user_id)->update(['user_id' => null]);
            TaskThread::on($connectionName)->where('user_id', $user->user_id)->update([
                'user_id' => null,
                'message_' => '[removed]',
            ]);
            Task::on($connectionName)
                ->where(function ($q) use ($user) {
                    $q->where('task_responsible_id', $user->user_id)
                      ->orWhere('assignee_id', $user->user_id);
                })
                ->update([
                    'task_responsible_id' => null,
                    'assignee_id' => null,
                ]);

            $user->projects()->detach();
            $user->blockEntries()->delete();
            $user->removeAdmin();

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

    // Create new user (admin action)
    public function createNewUser(Request $request)
    {
        $admin = $this->user();
        abort_unless($admin->isAdmin(), 403);

        $data = $request->validate([
            'username' => ['required', 'string', 'max:250', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:250', 'unique:users,email'],
            'password' => ['required', 'min:8'],
            'isAdmin'  => ['nullable'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $u = User::create([
                'username' => $data['username'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
            RegularUser::create(['user_id' => $u->user_id]);
            return $u;
        });

        return redirect()->route('admin.dashboard', ['tab' => 'users'])
            ->with('success', 'Utilizador criado com sucesso.');
    }
}
