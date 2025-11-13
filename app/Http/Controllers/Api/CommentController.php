<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class CommentController extends Controller
{
    public function store(Request $request, $task_id)
    {
        try {
            $validated = $request->validate([
                'content' => 'required|string',
            ]);

            $comment = Comment::create([
                'task_id' => $task_id,
                'user_id' => auth()->id(),
                'content' => $validated['content'],
            ]);

            return response()->json($comment, 201);
        } catch (\Exception $e) {
            Log::error('Comment Creation Failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to add comment'], 500);
        }
    }

    // GET /api/tasks/{task_id}/comments
    public function index($task_id)
    {
        try {
            $comments = Comment::where('task_id', $task_id)->with('user')->get();
            return response()->json($comments);
        } catch (\Exception $e) {
            Log::error('Comment Fetch Failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to fetch comments'], 500);
        }
    }
}
