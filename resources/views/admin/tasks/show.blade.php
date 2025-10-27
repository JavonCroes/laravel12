@extends('layouts.layoutadmin')

@section('content')
    <div class="mx-auto max-w-3xl space-y-2">
        <h1 class="mb-4 text-xl font-bold">Taak details</h1>
        <div class="rounded bg-white p-4 shadow">
            <p><strong>ID:</strong> {{ $task->id }}</p>
            <p><strong>Task:</strong> {{ $task->task }}</p>
            <p><strong>Begindatum:</strong> {{ $task->begindate }}</p>
            <p><strong>Einddatum:</strong> {{ $task->enddate ?? 'N/A' }}</p>
            <p><strong>Gebruiker:</strong> {{ optional($task->user)->name ?? 'N/A' }}</p>
            <p><strong>Project:</strong> {{ $task->project->name }}</p>
            <p><strong>Activity:</strong> {{ $task->activity->name }}</p>
            <p><strong>Aangemaakt op:</strong> {{ $task->created_at }}</p>
        </div>
    </div>
@endsection

