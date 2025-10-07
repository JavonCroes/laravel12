@extends('layouts.layoutpublic')

@section('content')
    <main class="mx-auto max-w-5xl p-6">
        <h1 class="mb-4 text-2xl font-bold">Projecten</h1>

        <div class="overflow-x-auto rounded bg-white p-4 shadow">
            <table class="min-w-full">
                <thead>
                <tr class="border-b">
                    <th class="py-2 text-left">ID</th>
                    <th class="py-2 text-left">Naam</th>
                    <th class="py-2 text-left">Beschrijving (≤350)</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($projects as $project)
                    <tr class="border-b">
                        <td class="py-2">{{ $project->id }}</td>
                        <td class="py-2">{{ $project->name }}</td>
                        <td class="py-2">{{ \Illuminate\Support\Str::limit($project->description, 350) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $projects->links() }}
        </div>
    </main>
@endsection
