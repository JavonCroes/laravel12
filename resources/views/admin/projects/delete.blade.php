@extends('layouts.layoutadmin')


@section('topmenu')
    <a class="rounded bg-gray-200 px-3 py-2" href="{{ route('projects.index') }}">Terug</a>
@endsection


@section('content')
    <form class="space-y-4" action="{{ route('projects.destroy', $project) }}" method="POST">
        @csrf
        @method('DELETE')


        <div>
            <label class="block text-sm font-medium">Naam</label>
            <input class="mt-1 w-full rounded border p-2" name="name" value="{{ $project->name }}" disabled />
        </div>
        <div>
            <label class="block text-sm font-medium">Beschrijving</label>
            <textarea class="mt-1 w-full rounded border p-2" name="description" rows="5" disabled>{{ $project->description }}</textarea>
        </div>


        <button class="rounded bg-red-600 px-4 py-2 text-white">Definitief verwijderen</button>
    </form>
@endsection
