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
        $projectId = $request->query('project');
        $email = $request->query('email');

        if ($projectId && $email) {
            Session::put('pending_project_invite', [
                'project_id' => (int) $projectId,
                'email'      => $email,
            ]);
        }

        return redirect()->route('register', [
            'email'          => $email,
            'invite_project' => $projectId,
        ]);
    }
}
