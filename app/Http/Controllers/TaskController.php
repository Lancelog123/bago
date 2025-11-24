<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // List all tasks with ponds
    public function index(Request $request)
    {
        $pond_id = $request->query('pond_id'); // optional filter

        $query = Task::with('ponds');

        // Filter by pond if pond_id is provided
        if ($pond_id) {
            $query->whereHas('ponds', function($q) use ($pond_id) {
                $q->where('ponds.id', $pond_id);
            });
        }

        $tasks = $query->orderBy('created_at', 'desc')->get();

        return response()->json(['data' => $tasks]);
    }

    // Create a new task and assign to multiple ponds
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'remarks' => 'nullable|string',
            'type' => 'required|in:feeding,medication,maintenance',
            'status' => 'nullable|in:pending,completed',
            'pond_ids' => 'required|array|min:1',
            'pond_ids.*' => 'integer|exists:ponds,id',
        ]);

        $task = Task::create([
            'title' => $request->title,
            'remarks' => $request->remarks,
            'type' => $request->type,
            'status' => $request->status ?? 'pending',
        ]);

        // Assign task to ponds
        $task->ponds()->sync($request->pond_ids);

        return response()->json([
            'message' => 'Task created successfully',
            'task' => $task->load('ponds')
        ], 201);
    }

    // Show a single task with ponds
    public function show($id)
    {
        $task = Task::with('ponds')->findOrFail($id);
        return response()->json($task);
    }

    // Update task and its pond assignments
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'remarks' => 'nullable|string',
            'type' => 'sometimes|required|in:feeding,medication,maintenance',
            'status' => 'sometimes|required|in:pending,completed',
            'pond_ids' => 'sometimes|array|min:1',
            'pond_ids.*' => 'integer|exists:ponds,id',
        ]);

        // Update task fields
        $task->update($request->only(['title', 'remarks', 'type', 'status']));

        // Update pond assignments if provided
        if ($request->has('pond_ids')) {
            $task->ponds()->sync($request->pond_ids);
        }

        return response()->json([
            'message' => 'Task updated successfully',
            'task' => $task->load('ponds')
        ]);
    }

    // Delete a task
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->ponds()->detach(); // Remove all pond relations
        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
