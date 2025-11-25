<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Routing\Controller as BaseLaravelController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

abstract class Controller extends BaseLaravelController
{
    /** Return authenticated user or abort */
    protected function user()
    {
        abort_unless(Auth::check(), 403);
        return Auth::user();
    }

    /** Convenience: just the user_id */
    protected function userId(): int
    {
        return $this->user()->user_id;
    }

    /** Check if user belongs to project */
    protected function authorizeMembership(int $projectId, int $userId)
    {
        abort_unless(
            DB::table('related_to')
                ->where('project_id', $projectId)
                ->where('user_id', $userId)
                ->exists(),
            403
        );
    }

    /** Same as above, but accepts Project or ID */
    protected function ensureProjectMembership($project)
    {
        $projectId = $project instanceof Project
            ? $project->project_id
            : $project;

        $this->authorizeMembership($projectId, $this->userId());
    }

    /** Whether authenticated user is the project coordinator */
    protected function isCoordinator(Project $project): bool
    {
        return $project->roleOf($this->userId()) === 'coordinator';
    }

    /** Abort with 403 unless user is coordinator */
    protected function abortUnlessCoordinator(Project $project)
    {
        abort_unless($this->isCoordinator($project), 403);
    }

    /** Safely decode JSON array inputs */
    protected function jsonArray($value): array
    {
        $decoded = json_decode($value ?? '[]', true);
        return is_array($decoded) ? $decoded : [];
    }
}
