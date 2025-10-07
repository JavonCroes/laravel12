<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin • Laravel Opdrachten</title>

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css','resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-gray-100">
<header class="bg-white shadow">
    <div class="mx-auto max-w-7xl px-4 py-6">
        <h1 class="text-2xl font-bold">Laravel Opdrachten</h1>
        @yield('topmenu')
    </div>
</header>

<main class="mx-auto max-w-7xl p-4">
    @if (session('status'))
        <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('status') }}</div>
    @endif
    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded bg-red-100 p-3 text-red-800">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
