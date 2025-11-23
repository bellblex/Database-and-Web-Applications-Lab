<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $totalProjects = DB::table('project')->count();
        $totalUsers = DB::table('users')->count();

        $users = DB::table('users')
            ->leftJoin('admins', 'admins.user_id', '=', 'users.user_id')
            ->select(
                'users.user_id',
                'users.username',
                'users.email',
                DB::raw('CASE WHEN admins.user_id IS NOT NULL THEN 1 ELSE 0 END AS is_admin')
            )
            ->orderBy('users.username')
            ->get();

        $stats = [
            'total_projects' => $totalProjects,
            'total_users' => $totalUsers,
        ];

        return view('pages.admindashboard', [
            'stats' => $stats,
            'users' => $users,
        ]);
    }
}
