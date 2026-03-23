<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\Task;

class IssueController extends Controller
{
    public function index()
    {
        $issues = Issue::with('project')->get();
        return view('issues.index', compact('issues'));
    }

 public function create()
{
    $projects = Project::all();
    $tasks = Task::all();

    return view('issues.create', compact('projects','tasks'));
}
public function updateStatus($id, $status)
{
    $issue = Issue::findOrFail($id);

    $issue->status = $status;
    $issue->save();

    return redirect()->back();
}

    public function store(Request $request)
    {
        Issue::create([
    'project_id' => $request->project_id,
    'task_id' => $request->task_id,
    'title' => $request->title,
    'description' => $request->description,
    'priority' => $request->priority,
    'status' => 'Open'
]);

        return redirect()->route('issues.index')
            ->with('success', 'Issue created successfully');
    }
}