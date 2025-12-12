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
            return view('partials.projects.search_results', [
                'projects' => collect()
            ]);
        }

        $projects = $this->search->searchProjects($userId, $search);

        return view('partials.projects.search_results', [
            'projects' => $projects
        ]);
    }

}
