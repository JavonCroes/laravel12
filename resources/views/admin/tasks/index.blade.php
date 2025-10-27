@extends('layouts.layoutadmin')

@section('content')
    <div class="mx-auto max-w-7xl">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-xl font-bold">Tasks</h1>
            <a href="{{ route('tasks.create') }}" class="rounded bg-blue-600 px-3 py-2 text-white">Nieuwe taak</a>
        </div>

        <div class="overflow-x-auto rounded bg-white p-4 shadow">
            <table class="min-w-full">
                <thead>
                <tr class="border-b text-left">
                    <th class="py-2">ID</th>
                    <th class="py-2">Task</th>
                    <th class="py-2">Begin</th>
                    <th class="py-2">Einde</th>
                    <th class="py-2">Gebruiker</th>
                    <th class="py-2">Project</th>
                    <th class="py-2">Activity</th>
                    <th class="py-2">Acties</th>
                </tr>
                </thead>
                <tbody>
                @foreach($tasks as $task)
                    <tr class="border-b">
                        <td class="py-2">{{ $task->id }}</td>
                        <td class="py-2">{{ \Illuminate\Support\Str::limit($task->task, 50) }}</td>
                        <td class="py-2">{{ $task->begindate }}</td>
                        <td class="py-2">
                            @php($fix = config('opdrachten.opdracht19_view_fix'))
                            @if ($fix && $tasks instanceof \Illuminate\Pagination\LengthAwarePaginator && $tasks->currentPage() === $tasks->lastPage())
                                {{ $task->enddate ? '' : '' }}
                            @else
                                {{ $task->enddate ?? '' }}
                            @endif
                        </td>
                        <td class="py-2">{{ optional($task->user)->name ?? 'N/A' }}</td>
                        <td class="py-2">{{ $task->project->name }}</td>
                        <td class="py-2">{{ $task->activity->name }}</td>
                        <td class="py-2 space-x-2">
                            <a href="{{ route('tasks.show', $task->id) }}" class="text-blue-600">Show</a>
                            <a href="{{ route('tasks.edit', $task->id) }}" class="text-yellow-600">Edit</a>
                            <a href="{{ route('tasks.delete', $task->id) }}" class="text-red-600">Delete</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $tasks->links() }}
        </div>
    </div>
@endsection
