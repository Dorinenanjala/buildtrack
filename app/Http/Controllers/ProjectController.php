<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Show all projects (with optional search)
    public function index(Request $request)
    {
        $search = $request->search;

        $projects = Project::with('tasks')
            ->when($search, function ($query, $search) {
                return $query->where('project_name', 'like', '%' . $search . '%');
            })
            ->paginate(5);

        return view('projects.index', compact('projects'));
    }

    // Show the Create Project form (Admin only)
    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('projects.create');
    }

    // Store a new project
    public function store(Request $request)
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'nullable|string',
        ]);

        Project::create([
            'project_name' => $request->project_name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status ?? 'Pending',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    // Show a single project
    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    // Edit project
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    // Update project
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'nullable|string',
        ]);

        $project->update([
            'project_name' => $request->project_name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status ?? $project->status,
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    // Delete project
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}