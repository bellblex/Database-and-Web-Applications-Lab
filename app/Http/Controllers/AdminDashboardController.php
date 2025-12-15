<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\RegularUser;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        $stats = [
            'total_projects' => Project::count(),
            'total_users'    => User::count(),
        ];

        $users = User::with('adminEntry')
            ->orderBy('username')
            ->get()
            ->map(fn($u) => [
                'id'       => $u->user_id,
                'username' => $u->username,
                'email'    => $u->email,
                'is_admin' => $u->isAdmin(),
            ])
            ->toArray();

        return view('pages.admin_dashboard', [
            'user'  => $user,
            'stats' => $stats,
            'users' => $users,
        ]);
    }

    // ... rest of the methods
}
