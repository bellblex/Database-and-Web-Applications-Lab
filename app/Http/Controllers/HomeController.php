<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth; 

class HomeController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        // Se estiver autenticado, redireciona logo para o dashboard adequado.
        if ($user) {
            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        // Convidados veem a landing page pública.
        return view('pages.home');
    }
}
