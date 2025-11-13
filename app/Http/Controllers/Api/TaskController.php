<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class TaskController extends Controller
{
    public function index($project_id)
    {
        try {
            $project = Project::findOrFail($project_id);
            $tasks = $project->tasks()->with('assignedUser')->get();

            return response()->json($tasks, 200);

        } catch (Exception $e) {
            Log::error('Error fetching tasks: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch tasks'], 500);
        }
    }

    public function show($id)
    {
        try {
            $task = Task::with('comments', 'assignedUser')->findOrFail($id);
            return response()->json($task, 200);

        } catch (Exception $e) {
            Log::error('Error fetching task details: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch task details'], 500);
        }
    }

    public function store(Request $request, $project_id, TaskAssignmentService $assignService)
    {
        try {
            $project = Project::findOrFail($project_id);

            $payload = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'assigned_user_id' => 'nullable|integer',
                'status' => 'nullable|in:open,in_progress,done',
                'due_date' => 'nullable|date',
            ]);

            $task = new Task($payload);
            $task->project_id = $project->id;
            $task->created_by = $request->user()->id;
            $task->save();

            if (!empty($payload['assigned_user_id'])) {
                $assignService->assign($task, $payload['assigned_user_id'], $request->user());
            }

            return response()->json($task, 201);

        } catch (Exception $e) {
            Log::error('Error creating task: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create task'], 500);
        }
    }

    public function update(Request $request, $id, TaskAssignmentService $assignService)
    {
        try {
            $task = Task::findOrFail($id);

            $payload = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'assigned_user_id' => 'nullable|integer',
                'status' => 'nullable|in:open,in_progress,done',
                'due_date' => 'nullable|date',
            ]);

            $task->update($request->only(['title', 'description', 'status', 'due_date']));

            if (array_key_exists('assigned_user_id', $payload) && $payload['assigned_user_id'] !== $task->assigned_user_id) {
                $assignService->assign($task, $payload['assigned_user_id'], $request->user());
            }

            return response()->json($task, 200);

        } catch (Exception $e) {
            Log::error('Error updating task: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to update task'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $task = Task::findOrFail($id);
            $task->delete();

            return response()->json(['message' => 'Task deleted successfully'], 204);

        } catch (Exception $e) {
            Log::error('Error deleting task: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to delete task'], 500);
        }
    }
}
