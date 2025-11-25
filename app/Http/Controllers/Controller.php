<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseLaravelController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

abstract class Controller extends BaseLaravelController
{
    //authenticated user or abort
    protected function user()
    {
        abort_unless(Auth::check(), 403);
        return Auth::user();
    }

    //Check if user belongs to a project
    protected function authorizeMembership(int $projectId, int $userId)
    {
        $isMember = DB::table('related_to')
            ->where('project_id', $projectId)
            ->where('user_id', $userId)
            ->exists();

        abort_unless($isMember, 403);
    }
}
