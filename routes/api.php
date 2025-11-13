<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\AuthController;


  Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

	Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');


Route::middleware('auth:sanctum')->group(function () {

	
	
	Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

	
    // Projects

    Route::get('/projects', [ProjectController::class,'index']);
	Route::post('/projects', [ProjectController::class,'store']); // maybe manager/admin
    Route::get('/projects/{id}', [ProjectController::class,'show']);
    Route::put('/projects/{id}', [ProjectController::class,'update'])->middleware('can:admin-only');
    Route::delete('/projects/{id}', [ProjectController::class,'destroy'])->middleware('can:admin-only');

    // Tasks
    Route::get('/projects/{project_id}/tasks', [TaskController::class,'index']);
    Route::get('/tasks/{id}', [TaskController::class,'show']);
    Route::post('/projects/{project_id}/tasks', [TaskController::class,'store'])->middleware('can:manager-only');
    Route::put('/tasks/{id}', [TaskController::class,'update'])->middleware('can:update-task,id');
    Route::delete('/tasks/{id}', [TaskController::class,'destroy'])->middleware('can:manager-only');

    // Comments
    Route::post('/tasks/{task_id}/comments', [CommentController::class,'store']);
    Route::get('/tasks/{task_id}/comments', [CommentController::class,'index']);
});
