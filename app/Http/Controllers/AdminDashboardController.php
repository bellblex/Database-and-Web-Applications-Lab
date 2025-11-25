<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $totalProjects = DB::table('project')->count();
        $totalUsers = DB::table('users')->count();
        $user = $this->user();
        $users = DB::table('users')
            ->leftJoin('admins', 'admins.user_id', '=', 'users.user_id')
            ->select(
                'users.user_id',
                'users.username',
                'users.email',
                DB::raw('CASE WHEN admins.user_id IS NOT NULL THEN 1 ELSE 0 END AS is_admin')
            )
            ->orderBy('users.username')
            ->get()->map(function($user) {
        return [
            'id' => $user->user_id, 
            'username' => $user->username,
            'email' => $user->email,
            'is_admin' => (bool)$user->is_admin, 
        ];
    })
    ->toArray();
        $stats = [
            'total_projects' => $totalProjects,
            'total_users' => $totalUsers,
        ];

        return view('pages.admin_dashboard', [
            'stats' => $stats,
            'users' => $users,
            'user' => $user
        ]);
    }
    public function update(Request $request)
    {
        $user = User::find($request->id);
        $user->username = $request->username;
        $user->email = $request->email;

        if($request->is_admin) {
            DB::table('admins')->updateOrInsert(
                ['user_id' => $user->id],
                ['user_id' => $user->id]
            );
        } else {
            DB::table('admins')->where('user_id', $user->id)->delete();
        }

        $user->save();

        return response()->json(['success' => true]);
    }
}
