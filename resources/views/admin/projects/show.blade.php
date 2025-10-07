@extends('layouts.layoutadmin')


@section('topmenu')
    <a class="rounded bg-gray-200 px-3 py-2" href="{{ route('projects.index') }}">Terug</a>
@endsection


@section('content')
    <div class="rounded bg-white p-4 shadow">
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div><dt class="font-semibold">ID</dt><dd>{{ $project->id }}</dd></div>
            <div><dt class="font-semibold">Naam</dt><dd>{{ $project->name }}</dd></div>
            <div class="md:col-span-2"><dt class="font-semibold">Beschrijving</dt><dd>{{ $project->description }}</dd></div>
            <div><dt class="font-semibold">Aangemaakt op</dt><dd>{{ $project->created_at }}</dd></div>
        </dl>
    </div>
@endsection
