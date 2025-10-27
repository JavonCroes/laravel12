@extends('layouts.layoutadmin')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-4 text-xl font-bold">Taak verwijderen</h1>
        <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" class="space-y-4">
            @csrf
            @method('DELETE')
            <div>
                <label class="block text-sm font-medium">Task</label>
                <input type="text" name="task" class="mt-1 w-full rounded border p-2" value="{{ $task->task }}" disabled>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium">Begindatum</label>
                    <input type="date" name="begindate" class="mt-1 w-full rounded border p-2" value="{{ $task->begindate }}" disabled>
                </div>
                <div>
                    <label class="block text-sm font-medium">Einddatum</label>
                    <input type="date" name="enddate" class="mt-1 w-full rounded border p-2" value="{{ $task->enddate }}" disabled>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Gebruiker</label>
                <select name="user_id" class="mt-1 w-full rounded border p-2" disabled>
                    @if($task->user)
                        <option value="{{ $task->user->id }}">{!! $task->user->name !!}</option>
                    @endif
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Project</label>
                <select name="project_id" class="mt-1 w-full rounded border p-2" disabled>
                    <option value="{{ $task->project->id }}">{{ $task->project->name }}</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Activity</label>
                <select name="activity_id" class="mt-1 w-full rounded border p-2" disabled>
                    <option value="{{ $task->activity->id }}">{{ $task->activity->name }}</option>
                </select>
            </div>
            <div>
                <button type="submit" class="rounded bg-red-600 px-4 py-2 text-white">Verwijderen</button>
            </div>
        </form>
    </div>
@endsection
