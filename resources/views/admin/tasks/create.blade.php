@extends('layouts.layoutadmin')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-4 text-xl font-bold">Taak aanmaken</h1>
        <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium">Task</label>
                <input type="text" name="task" class="mt-1 w-full rounded border p-2" value="{{ old('task') }}">
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium">Begindatum</label>
                    <input type="date" name="begindate" class="mt-1 w-full rounded border p-2" value="{{ old('begindate') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium">Einddatum</label>
                    <input type="date" name="enddate" class="mt-1 w-full rounded border p-2" value="{{ old('enddate') }}">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Gebruiker</label>
                <select name="user_id" class="mt-1 w-full rounded border p-2">
                    <option value="">-- Geen --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Project</label>
                <select name="project_id" class="mt-1 w-full rounded border p-2">
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Activity</label>
                <select name="activity_id" class="mt-1 w-full rounded border p-2">
                    @foreach($activities as $activity)
                        <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Opslaan</button>
            </div>
        </form>
    </div>
@endsection

