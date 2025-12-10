<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\RegularUser;
use App\Models\Admin;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $user = $this->user();

        // -----------------------------
        // STATISTICS USING ELOQUENT
        // -----------------------------
        $stats = [
            'total_projects' => Project::count(),
            'total_users'    => User::count(),
        ];

        // -----------------------------
        // USER LIST WITH ADMIN FLAG
        // -----------------------------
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
        // UPDATE ADMIN ROLE USING ELOQUENT this will break 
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



    public function createNewUser(Request $request)
{
    $info = $request->validate([
        'username' => 'required|string|max:250|unique:users,username',
        'email'    => 'required|email|max:250|unique:users,email',
        'password' => 'required|min:8',
        'isAdmin'  => 'nullable'
    ]);

    // 1. Create the user and save it to generate user_id
    $user = new User([
        'username' => $info['username'],
        'email'    => $info['email'],
        'password' => Hash::make($info['password']),
    ]);
    $user->save(); // ensures user_id exists

    // 2. Assign admin or regular profile
    if ($request->boolean('isAdmin')) {
        // Make sure makeAdmin uses existing user_id
        $user->makeAdmin();
    } else {
        RegularUser::create([
            'user_id'     => $user->user_id,
            'profile_pic' => null,
        ]);
    }

    return redirect()->back()->with('success', 'Conta criada.');
}



}
