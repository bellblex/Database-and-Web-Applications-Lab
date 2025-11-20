<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile.
     */
    public function show()
    {
        $user = Auth::user();
        $projectIds = DB::table('related_to')
            ->where('user_id', $user->user_id)
            ->pluck('project_id');

        if ($projectIds->isEmpty()) {
            $stats = [
                'projects' => 0,
                'completed_tasks' => 0,
                'active_tasks' => 0,
            ];
            $recentProjects = collect();
        } else {
            $stats = [
                'projects' => $projectIds->count(),
                'completed_tasks' => Task::whereIn('project_id', $projectIds)
                    ->where('status', 'Done')
                    ->count(),
                'active_tasks' => Task::whereIn('project_id', $projectIds)
                    ->where('status', '!=', 'Done')
                    ->count(),
            ];

            $recentProjects = DB::table('project')
                ->whereIn('project_id', $projectIds)
                ->orderByDesc('created_at')
                ->limit(3)
                ->get()
                ->map(function ($project) {
                    return [
                        'name' => $project->name,
                        'description' => $project->description,
                        'created_at' => $project->created_at
                            ? Carbon::parse($project->created_at)->format('d M Y')
                            : null,
                    ];
                });
        }

        return view('pages.profile', [
            'user' => $user,
            'stats' => $stats,
            'recentProjects' => $recentProjects,
        ]);
    }
}

