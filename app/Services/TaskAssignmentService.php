<?php

namespace App\Services;


use App\Models\Task;
use App\Models\User;
use App\Jobs\SendTaskAssignedJob;
use Illuminate\Validation\ValidationException;


class TaskAssignmentService
{
		public function assign(Task $task, int $userId, $actor = null): Task
		{
		$user = User::find($userId);
		if (!$user) {
		throw ValidationException::withMessages(['assigned_user_id' => 'User not found.']);
		}


		if (property_exists($user, 'is_active') && !$user->is_active) {
		throw ValidationException::withMessages(['assigned_user_id' => 'User is not active.']);
		}


		$task->assigned_user_id = $user->id;
		$task->save();


		SendTaskAssignedJob::dispatch($task, $actor ? $actor->id : null);


		return $task;
		}
}