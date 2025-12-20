<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Project;
use Illuminate\Support\Arr;

use Illuminate\View\View;

use App\Models\User;
use App\Models\RegularUser;

class RegisterController extends Controller
{
    /**
     * Show the user registration form.
     */
    public function showRegistrationForm(): View
    {
        // Render the registration view.
        return view('auth.register');
    }

    /**
     * Handle a new user registration request.
     *
     * This method:
     * - Validates the registration input data.
     * - Creates a new user with a hashed password.
     * - Logs the user in automatically after registration.
     * - Regenerates the session to prevent fixation attacks.
     * - Redirects the user to the cards page with a success message.
     */
    public function register(Request $request)
    {
        // Validate registration input.
        $request->validate([
            'username' => 'required|string|max:250|unique:users,username',
            'email' => 'required|email|max:250|unique:users,email',
            'password' => 'required|min:8|confirmed'
        ]);

        // Create the new user with regular profile in a transaction.
        $user = \DB::transaction(function () use ($request) {
            $u = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);
            RegularUser::create(['user_id' => $u->user_id]);
            return $u;
        });

        // Attempt login for the newly registered user.
        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);

        // Regenerate session for security (protection against session fixation).
        $request->session()->regenerate();

        // If came from an invite, attach user to project
        $invite = Session::get('pending_project_invite');
        $requestInvite = [
            'project_id' => $request->input('invite_project'),
            'email'      => $request->input('invite_email'),
        ];
        $mergedInvite = $invite ?: $requestInvite;

        if ($mergedInvite && ($mergedInvite['email'] ?? null) === $user->email) {
            $projectId = Arr::get($mergedInvite, 'project_id');
            if ($projectId) {
                $project = Project::find($projectId);
                if ($project && !$project->hasMember($user->user_id)) {
                    $project->users()->syncWithoutDetaching([
                        $user->user_id => [
                            'user_role' => 'normal',
                            'is_favorite' => false,
                        ]
                    ]);
                }
            }
        }
        Session::forget('pending_project_invite');

        // Redirect to cards page with a success message.
        return redirect()->route('dashboard')
            ->with('success', 'Conta criada com sucesso. Bem-vindo ao Atlas!');
    }
}
