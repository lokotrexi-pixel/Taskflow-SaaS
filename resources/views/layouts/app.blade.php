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
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TaskFlow') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="font-[Inter] bg-[#09090F] text-white antialiased">


<div class="min-h-screen relative overflow-hidden">

    {{-- Background --}}
    <div
        class="absolute inset-0
        bg-[linear-gradient(rgba(255,255,255,0.05)_1px,transparent_1px),
        linear-gradient(90deg,rgba(255,255,255,0.05)_1px,transparent_1px)]
        bg-[size:60px_60px] opacity-40">
    </div>

    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-indigo-600/20 blur-[150px] rounded-full"></div>

    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-fuchsia-600/20 blur-[180px] rounded-full"></div>

    <div class="relative z-10">

        @auth

            @include('layouts.navbar', [
                'navbarWorkspaces' => $navbarWorkspaces,
                'activeWorkspace' => $activeWorkspace,
            ])

        @endauth

        <main class="max-w-7xl mx-auto px-6 py-10 page-enter" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

            {{ $slot }}

        </main>

    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {

        if (!document.startViewTransition) return;

        document.querySelectorAll('a').forEach(link => {

            const url = new URL(link.href);

            if (
                url.origin === window.location.origin &&
                !link.href.includes('#')
            ) {

                link.addEventListener('click', e => {

                    e.preventDefault();

                    document.startViewTransition(() => {
                        window.location.href = link.href;
                    });

                });

            }

        });

    });
</script>
</body>

</html>