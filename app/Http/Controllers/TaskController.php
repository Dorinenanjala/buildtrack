<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Show form to create a task
    public function create(Project $project)
    {
        $users = User::all(); // get all users for dropdown
        return view('tasks.create', compact('project', 'users'));
    }
public function index()
{
    $tasks = Task::all();

    return view('tasks.index', compact('tasks'));
}

    // Store a new task
    public function store(Request $request)
    {
        $request->validate([
            'task_name'  => 'required|string|max:255',
            'status'     => 'nullable|string|in:Pending,Ongoing,Completed',
            'assigned_to'=> 'nullable|exists:users,id',
            'project_id' => 'required|exists:projects,id',
        ]);

        Task::create($request->only('task_name','status','assigned_to','project_id'));

        return redirect()->route('projects.show', $request->project_id)
                         ->with('success', 'Task created successfully.');
    }

    // Show form to edit a task
    public function edit(Task $task)
    {
        $users = User::all();
        return view('tasks.edit', compact('task', 'users'));
    }

    // Update a task
    public function update(Request $request, $id)
{
    $task = Task::findOrFail($id);

    $task->update([
        'status' => $request->status,
        'assigned_to' => $request->assigned_to ?? $task->assigned_to,
    ]);

    return redirect()->back();
}

    // Delete a task
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('projects.show', $task->project_id)
                         ->with('success', 'Task deleted successfully.');
    }
}