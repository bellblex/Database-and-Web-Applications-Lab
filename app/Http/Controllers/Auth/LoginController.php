<?php
 
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{

    /**
     * Show the login form.
     *
     * If the user is already authenticated, redirect them
     * to the cards dashboard instead of showing the form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        } else {
            return view('auth.login');
        }
    }

    /**
     * Process an authentication attempt.
     *
     * Validates the incoming request, checks the provided
     * credentials, and logs the user in if successful.
     * The session is regenerated to protect against session fixation.
     */
   public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Blocked accounts cannot log in
        $user = User::with('latestBlock')->where('email', $credentials['email'])->first();
        if ($user && $user->isBlocked()) {
            return back()->withErrors([
                'email' => $user->activeBlockReason()
                    ? 'A sua conta está bloqueada: ' . $user->activeBlockReason()
                    : 'A sua conta está bloqueada.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Decide destination by role
            $destinationRoute = Auth::user()->isAdmin()
                ? 'admin.dashboard'
                : 'dashboard';

            // Always go to the dashboard (no intended)
            return redirect()
                ->route($destinationRoute)
                ->with('success', 'Sessão iniciada com sucesso.');
        }

        return back()->withErrors([
            'email' => 'Credenciais inválidas. Confirma o email e a palavra-passe.',
        ])->onlyInput('email');
    }
}
