<?php
namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index(Request $request)
    {
        $projectId = $request->query('project_id');
        if (!$projectId) {
            return response()->json(['error' => 'Project ID required'], 400);
        }

    
        $tags = Tag::where('project_id', $projectId)->get();

        return response()->json($tags);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'project_id' => 'required|exists:project,project_id',
        ]);

        $tag = Tag::create($data);
        return response()->json($tag);
    }

    public function destroy(Tag $tag)
    {
        $tag->tasks()->detach(); 
        $tag->delete();

        return response()->json(['success' => true]);
    }
}
