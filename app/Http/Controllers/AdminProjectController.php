<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Support\Facades\Gate;

class AdminProjectController extends Controller
{
    public function index()
    {
        Gate::authorize('admin-access');

        
        $projects = Project::orderBy('name')
            ->latest()
            ->get()
            ->map(fn ($p) => [
                'id'           => $p->project_id,
                'name'         => $p->name,
                'description'  => $p->description,
                'members'      => $p->teamCount(),
                'coordinator'=> $p->getCoordinator()->username ??"null",
                'created_at'   => $p->created_at?->format('d M Y'),
            ]);

        return view('pages.admin_projects_list', [
            'user'     => auth()->user(),
            'projects' => $projects,
        ]);
    }

    public function show(Project $project)
    {
        return view('admin.projects.show', compact('project'));
    }
}
