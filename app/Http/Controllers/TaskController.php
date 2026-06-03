<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::all();
        $selectedProjectId = $request->query('project_id');

        $query = Task::orderBy('priority', 'asc');

        if ($selectedProjectId) {
            $query->where('project_id', $selectedProjectId);
        }

        $tasks = $query->get();

        return view('tasks', compact('tasks', 'projects', 'selectedProjectId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        // Calculate next priority (at the end of the list)
        $maxPriority = Task::max('priority') ?? 0;
        $nextPriority = $maxPriority + 1;

        Task::create([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'priority' => $nextPriority,
        ]);

        return redirect()->back()->with('success', 'Task created successfully!');
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        $task->update([
            'name' => $request->name,
            'project_id' => $request->project_id,
        ]);

        return redirect()->back()->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->back()->with('success', 'Task deleted successfully!');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:tasks,id',
        ]);

        $ids = $request->ids;

        // Transaction to ensure all or nothing is updated
        \DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                Task::where('id', $id)->update(['priority' => $index + 1]);
            }
        });

        return response()->json(['status' => 'success', 'message' => 'Priorities updated successfully']);
    }
}
