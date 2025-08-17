<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Resources\TaskResource;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::paginate(10);
        return response()->json([
            'status' => true,
            'data' => TaskResource::collection($tasks),
            'meta' => [
            'current_page' => $tasks->currentPage(),
            'last_page' => $tasks->lastPage(),
            'per_page' => $tasks->perPage(),
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
       return response()->json([
            'status' => true,
            'data' => new TaskResource($task)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $data = $request->safe()->all();
        $task = Task::create($data);
        return response()->json([
            'status' => true,
            'data' => new TaskResource($task),
            'message' => 'the task stored successfully'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $data = $request->safe()->all();
        $task->update($data);
        return response()->json([
            'status' => true,
            'data' => new TaskResource($task),
            'message' => 'the task updated successfully'

        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Task $task)
    {
        $task->delete();
        return response()->json([
            'status' => true,
            'message' => 'the task deleted successfully'
        ]);
    }

    public function updateTaskStatus(UpdateTaskStatusRequest $request, Task $task){
        $data = $request->safe()->all();
        $task->update($data);
        return response()->json([
            'status' => true,
            'data' => new TaskResource($task),
            'message' => 'the task status updated successfully'
        ]);
    }
}
