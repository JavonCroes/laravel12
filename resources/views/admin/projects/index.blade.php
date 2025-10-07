@extends('layouts.layoutadmin')

@section('content')
    <div class="overflow-x-auto rounded bg-white p-4 shadow">
        <table class="min-w-full">
            <thead>
            <tr class="border-b">
                <th class="py-2 text-left">ID</th>
                <th class="py-2 text-left">Naam</th>
                <th class="py-2 text-left">Beschrijving (≤50)</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($projects as $project)
                <tr class="border-b">
                    <td class="py-2">{{ $project->id }}</td>
                    <td class="py-2">{{ $project->name }}</td>
                    <td class="py-2">{{ \Illuminate\Support\Str::limit($project->description, 50) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="py-4 text-center text-gray-500">Geen projecten</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
