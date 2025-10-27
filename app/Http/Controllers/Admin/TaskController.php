<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskStoreRequest;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class TaskController extends Controller
{

    public function index(): View
    {
        $tasks = Task::with(['user','project','activity'])->orderBy('id')->paginate(15);
        return view('admin.tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('admin.tasks.create', [
            'users' => User::orderBy('name')->get(),
            'projects' => Project::orderBy('id')->get(),
            'activities' => Activity::orderBy('id')->get(),
        ]);
    }

    public function store(TaskStoreRequest $request): Response|RedirectResponse
    {
        $data = $request->validated();
        if (empty($data)) {
            return response('OK', 200);
        }

        $task = new Task();
        $task->task = $data['task'];
        $task->begindate = $data['begindate'];
        $task->enddate = $data['enddate'] ?? null;
        $task->user_id = $data['user_id'] ?? null;
        $task->project_id = $data['project_id'];
        $task->activity_id = $data['activity_id'];
        $task->save();

        return to_route('tasks.index')->with('status', 'Taak: '.$task->task.' is aangemaakt');
    }

    public function show(Task $task): View
    {
        $task->load(['user','project','activity']);
        return view('admin.tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        return view('admin.tasks.edit', [
            'task' => $task,
            'users' => User::orderBy('name')->get(),
            'projects' => Project::orderBy('id')->get(),
            'activities' => Activity::orderBy('id')->get(),
        ]);
    }

    public function update(TaskStoreRequest $request, Task $task): Response|RedirectResponse
    {
        $data = $request->validated();
        if (empty($data)) {
            return response('OK', 200);
        }

        $task->task = $data['task'];
        $task->begindate = $data['begindate'];
        $task->enddate = $data['enddate'] ?? null;
        $task->user_id = $data['user_id'] ?? null;
        $task->project_id = $data['project_id'];
        $task->activity_id = $data['activity_id'];
        $task->save();

        return to_route('tasks.index')->with('status', 'Taak: '.$task->task.' is gewijzigd');
    }

    public function delete(Task $task): View
    {
        $task->load(['user','project','activity']);
        return view('admin.tasks.delete', [
            'task' => $task,
            'users' => User::orderBy('name')->get(),
            'projects' => Project::orderBy('id')->get(),
            'activities' => Activity::orderBy('id')->get(),
        ]);
    }

    public function destroy(Task $task): RedirectResponse|Response
    {
        if (config('opdrachten.tasks_destroy_placeholder')) {
            return response('OK', 200);
        }

        $message = 'Taak: '.$task->task.' is verwijderd';
        $task->delete();
        return to_route('tasks.index')->with('status', $message);
    }
}
