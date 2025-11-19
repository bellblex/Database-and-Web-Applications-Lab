<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get only projects the logged-in user is part of
        $projects = $user->projects()
                     ->withPivot('user_role')
                     ->orderBy('created_at', 'desc')
                     ->get();

        return view('projects.index', compact('projects'));
    }
}
