@php
    use Illuminate\Support\Facades\Auth;

    $navbarWorkspaces = Auth::check()
        ? \App\Models\Workspace::where('user_id', Auth::id())->get()
        : collect();

    $activeWorkspace = session('active_workspace_id');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'TaskFlow') }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="font-[Inter] bg-[#09090F] text-white antialiased">

<div class="min-h-screen">

    @auth
        @include('layouts.navbar')
    @endauth

    <main class="max-w-7xl mx-auto px-6 py-10">
        {{ $slot }}
    </main>

</div>

</body>
</html>