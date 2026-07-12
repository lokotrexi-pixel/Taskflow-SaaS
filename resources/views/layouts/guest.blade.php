<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TaskFlow SaaS</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="min-h-screen overflow-hidden bg-[#09090B] text-white">

    {{-- Background Blur --}}
    <div
        class="fixed -top-32 -left-32 w-[500px] h-[500px]
               rounded-full blur-[140px]
               bg-blue-500/20 pointer-events-none">
    </div>

    <div
        class="fixed bottom-[-120px] right-[-120px]
               w-[520px] h-[520px]
               rounded-full blur-[140px]
               bg-violet-600/20 pointer-events-none">
    </div>

    {{-- Grid --}}
    <div class="fixed inset-0 opacity-[0.03]"
         style="
         background-image:
         linear-gradient(rgba(255,255,255,.12) 1px,transparent 1px),
         linear-gradient(90deg,rgba(255,255,255,.12) 1px,transparent 1px);
         background-size:60px 60px;">
    </div>

    <div class="relative min-h-screen flex items-center justify-center px-6">

        <div class="w-full max-w-md">

            {{-- Logo --}}
            <div class="text-center mb-8">

                <a href="/">

                    <h1 class="text-4xl font-extrabold">

                        <span class="gradient-text">

                            TaskFlow

                        </span>

                    </h1>

                </a>

                <p class="text-slate-400 mt-3">

                    Modern Project Management SaaS

                </p>

            </div>

            {{-- Card --}}
            <div
                class="glass-card
                       rounded-3xl
                       p-8
                       shadow-2xl">

                {{ $slot }}

            </div>

        </div>

    </div>

</body>

</html>