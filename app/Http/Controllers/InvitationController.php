<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class InvitationController extends Controller
{
    /**
     * Accept a project invite (signed URL).
     * Stores pending invite in session and redirects to register page.
     */
    public function accept(Request $request)
    {
        // Dados vindos do link assinado (project id + email)
        $projectId = $request->query('project');
        $email = $request->query('email');

        // Guarda convite na sessão para ser usado no registo
        if ($projectId && $email) {
            Session::put('pending_project_invite', [
                'project_id' => (int) $projectId,
                'email'      => $email,
            ]);
        }

        // Redireciona para o registo já com email/projeto preenchidos
        return redirect()->route('register', [
            'email'          => $email,
            'invite_project' => $projectId,
        ]);
    }
}
