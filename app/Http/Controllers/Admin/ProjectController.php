<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Requests\ProjectStoreRequest;
use Illuminate\Validation\Rule;
use App\Http\Requests\ProjectUpdateRequest;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', ['projects' => $projects]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectStoreRequest $request)
    {
        $project = new \App\Models\Project();
        $project->name = $request->name;
        $project->description = $request->description;
        $project->save();

        return to_route('projects.index')
            ->with('status', "Project {$project->name} is aangemaakt");
    }

    /**
     * Display the specified resource.

     */
    public function show(\App\Models\Project $project)
    {
        return view('admin.projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.

     */
    public function edit(\App\Models\Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.

     */
    public function update(ProjectUpdateRequest $request, Project $project)
    {

        $project->name = $request->name;
        $project->description = $request->description;
        $project->save();

        return to_route('projects.index')->with('status', "Project {$project->name} is gewijzigd");
    }

    /**
     * Remove the specified resource from storage.

     */

    public function delete(\App\Models\Project $project)
    {
        return view('admin.projects.delete', compact('project'));
    }
    public function destroy(\App\Models\Project $project)
    {
        $name = $project->name;
        $project->delete();

        return to_route('projects.index')
            ->with('status', "Project {$name} is verwijderd");
    }
}
