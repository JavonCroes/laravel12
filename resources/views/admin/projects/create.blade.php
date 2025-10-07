@extends('layouts.layoutadmin')


@section('topmenu')
    <a class="rounded bg-gray-200 px-3 py-2" href="{{ route('projects.index') }}">Terug</a>
@endsection


@section('content')
    <form class="space-y-4" action="{{ route('projects.store') }}" method="POST">
        @csrf
        <div>
            <label class="block text-sm font-medium">Naam</label>
            <input class="mt-1 w-full rounded border p-2" name="name" value="{{ old('name') }}" required />
        </div>
        <div>
            <label class="block text-sm font-medium">Beschrijving</label>
            <textarea class="mt-1 w-full rounded border p-2" name="description" rows="5" required>{{ old('description') }}</textarea>
        </div>
        <button class="rounded bg-blue-600 px-4 py-2 text-white">Opslaan</button>
    </form>
@endsection
