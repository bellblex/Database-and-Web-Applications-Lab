<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show marketing landing for guests and dashboard for authenticated users.
     */
    public function __invoke()
    {
        if (! Auth::check()) {
            return view('pages.home');
        }

        $user = Auth::user();

        $projects = collect([
            [
                'name' => 'Website Redesign',
                'next_milestone' => 'Sprint review',
                'progress' => 75,
                'tasks_total' => 18,
                'tasks_done' => 12,
            ],
            [
                'name' => 'Mobile App Launch',
                'next_milestone' => 'Beta feedback',
                'progress' => 48,
                'tasks_total' => 21,
                'tasks_done' => 10,
            ],
        ]);

        $recentTasks = collect([
            [
                'description' => 'Atualizar roadmap trimestral',
                'project' => 'Website Redesign',
                'done' => true,
            ],
            [
                'description' => 'Rever resultados de testes de usabilidade',
                'project' => 'Mobile App Launch',
                'done' => false,
            ],
            [
                'description' => 'Preparar report para stakeholders',
                'project' => 'Ops Dashboard',
                'done' => false,
            ],
        ]);

        return view('pages.dashboard', [
            'user' => $user,
            'projects' => $projects,
            'stats' => [
                'total_projects' => 3,
                'completed_tasks' => 156,
                'active_tasks' => 48,
            ],
            'recentTasks' => $recentTasks,
        ]);
    }
}
