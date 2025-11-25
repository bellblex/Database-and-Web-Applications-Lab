<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $user = $this->user();

        // ---------------------------------------------------------
        // STATISTICS
        // ---------------------------------------------------------
        $stats = [
            'total_projects' => DB::table('project')->count(),
            'total_users'    => DB::table('users')->count(),
        ];

        // ---------------------------------------------------------
        // USER LIST + ADMIN FLAG
        // ---------------------------------------------------------
        $users = DB::table('users')
            ->leftJoin('admins', 'admins.user_id', '=', 'users.user_id')
            ->select(
                'users.user_id',
                'users.username',
                'users.email',
                DB::raw('CASE WHEN admins.user_id IS NOT NULL THEN 1 ELSE 0 END AS is_admin')
            )
            ->orderBy('users.username')
            ->get()
            ->map(function ($u) {
                return [
                    'id'       => $u->user_id,
                    'username' => $u->username,
                    'email'    => $u->email,
                    'is_admin' => (bool) $u->is_admin,
                ];
            })
            ->toArray();

        return view('pages.admin_dashboard', [
            'user'  => $user,
            'stats' => $stats,
            'users' => $users,
        ]);
    }

    // ---------------------------------------------------------
    // UPDATE USER 
    // ---------------------------------------------------------
    public function update(Request $request)
    {
        $admin = $this->user(); // Just to enforce auth (only logged users)

        $user = User::findOrFail($request->id);

        // Update basic user fields
        $user->username = $request->username;
        $user->email    = $request->email;
        $user->save();

        // Update admin role
        if ($request->boolean('is_admin')) {
            DB::table('admins')->updateOrInsert(
                ['user_id' => $user->user_id],
                ['user_id' => $user->user_id]
            );
        } else {
            DB::table('admins')->where('user_id', $user->user_id)->delete();
        }

        return response()->json(['success' => true]);
    }
}
