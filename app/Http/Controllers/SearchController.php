<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SearchService;

class SearchController extends Controller
{
    protected SearchService $search;

    public function __construct(SearchService $service)
    {
        $this->search = $service;
    }

    public function __invoke(Request $request)
    {
        $userId = $this->userId();
        $search = trim($request->query('search', ''));
        $type   = $request->query('type', 'all');

        if ($search === '') {
            if ($request->ajax()) {
                return view('partials.dashboard.search_results', [
                    'projects' => [],
                    'tasks' => []
                ]);
            }

            return response()->json([
                'projects' => [],
                'tasks' => []
            ]);
        }

        $results = match ($type) {
            'projects' => ['projects' => $this->search->searchProjects($userId, $search)],
            'tasks'    => ['tasks'    => $this->search->searchTasks($userId, $search)],
            default    => $this->search->searchAll($userId, $search),
        };

        // -----------------------------------------
        // DASHBOARD AJAX 
        // -----------------------------------------
        if ($request->ajax()) {
            return view('partials.dashboard.search_results', $results);
        }

        // -----------------------------------------
        // NORMAL API RESPONSE 
        // -----------------------------------------
        return response()->json($results);
    }

public function projects(Request $request)
{
    $userId = $this->userId();
    $search = trim($request->query('search', ''));

    if ($search === '') {
        return response(''); // empty html => your JS shows empty state / resets
    }

    $projects = $this->search
        ->searchProjects($userId, $search)
        ->map(fn ($project) => $this->toProjectCard($project));

    // Build ONLY the card HTML (no grid, no wrappers)
    $html = $projects->map(function ($project) {
        return view('partials.projects.project_card', ['project' => $project])->render();
    })->implode('');

    return response($html);
}

private function toProjectCard($project): array
{
    return [
        'id'             => $project->project_id,
        'name'           => $project->name,
        'description'    => $project->description,
        'progress'       => $project->progress ?? 0,
        'date'           => optional($project->created_at)->format('d/m/Y') ?? '',
        'members'        => $project->members_count ?? 0,
        'is_favorite'    => $project->is_favorite ?? false,
        'is_coordinator' => $project->is_coordinator ?? false,
    ];
}



}
