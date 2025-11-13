<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;



class ProjectController extends Controller
{
        public function index()
    {
        try {
            $projects = Project::all();
            return response()->json($projects);
        } catch (\Exception $e) {
            Log::error('Project List Failed', [
                'error' => $e->getMessage(),
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
            ]);
            return response()->json(['message' => 'Failed to fetch projects'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|string',
            ]);

            $project = Project::create($validated);
            return response()->json($project, 201);

        } catch (\Exception $e) {
            Log::error('Project Creation Failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to create project'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $project = Project::findOrFail($id);
            $project->update($request->all());
            return response()->json($project);
        } catch (\Exception $e) {
            Log::error('Project Update Failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to update project'], 500);
        }
    }

    

    public function destroy($id)
    {
        try {
            $project = Project::findOrFail($id);
            $project->delete();
            return response()->json(['message' => 'Project deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Project Deletion Failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to delete project'], 500);
        }
    }

}
