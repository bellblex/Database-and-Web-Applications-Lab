<?php

namespace App\Http\Controllers;

use App\Models\Project;

class AdminProjectController extends Controller
{
    public function show(Project $project)
    {
        $admin = $this->user();
        abort_unless($admin->isAdmin(), 403);

        $project->load([
            'users' => fn($query) => $query->select('users.user_id', 'users.username', 'users.email'),
            'tasks' => fn($query) => $query
                ->with([
                    'responsible:user_id,username',
                    'assignee:user_id,username',
                ])
                ->orderByDesc('created_at')
                ->limit(8),
        ]);

        $members = $project->users->map(function ($member) {
            return [
                'id'       => $member->user_id,
                'username' => $member->username,
                'email'    => $member->email,
                'role'     => $member->pivot?->user_role ?? 'member',
            ];
        })->sortBy(fn($member) => $member['role'] === 'coordinator' ? 0 : 1)->values();

        $recentTasks = $project->tasks->map(fn($task) => [
            'id'          => $task->task_id,
            'name'        => $task->name,
            'status'      => $task->status,
            'priority'    => $task->priority,
            'responsible' => $task->responsible?->username,
            'assignee'    => $task->assignee?->username,
            'created_at'  => $task->created_at?->format('M d, Y'),
            'due_at'      => $task->due_at?->format('M d, Y'),
        ]);

        $summary = $project->computeSummary();

        return view('pages.admin_project_details', [
            'user'        => $admin,
            'project'     => $project,
            'summary'     => $summary,
            'members'     => $members,
            'recentTasks' => $recentTasks,
        ]);
    }
}
