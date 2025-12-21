<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\RegularUser;
use Illuminate\Support\Facades\Gate;



class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        Gate::authorize('admin-access');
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
    public function createNewUser(Request $request){
        $this->authorize('admin-access');
    $info = $request->validate([
        'username' => 'required|string|max:250|unique:users,username',
        'email'    => 'required|email|max:250|unique:users,email',
        'password' => 'required|min:8',
        'isAdmin'  => 'nullable'
    ]);

    $user = new User([
        'username' => $info['username'],
        'email'    => $info['email'],
        'password' => Hash::make($info['password']),
    ]);
    $user->save(); 


    if ($request->boolean('isAdmin')) {
        // Make sure makeAdmin uses existing user_id
        $user->makeAdmin();
    } else {
        RegularUser::create([
            'user_id'     => $user->user_id,
            'profile_pic' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ]);
    }

    return redirect()->back()->with('success', 'Conta criada.');
}


    // ============================================================
    // UPDATE USER (USERNAME, EMAIL, ADMIN ROLE)
    // ============================================================
    public function update(Request $request)
    {
        $this->authorize('admin-access');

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





}
