# Opened Files
## File Name
resources\views\layouts\app.blade.php
## File Content
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'TaskFlow') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @php
        use Illuminate\Support\Facades\Auth;

        $navbarWorkspaces = Auth::check()
            ? \App\Models\Workspace::where('user_id', Auth::id())->get()
            : collect();

        $activeWorkspace = session('active_workspace_id');
    @endphp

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

            @include('layouts.navbar')

        @endauth

        <main class="max-w-7xl mx-auto px-6 py-10">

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
# Opened Files
## File Name
resources\views\components\app-layout.blade.php
## File Content
@php
    use Illuminate\Support\Facades\Auth;

    $navbarWorkspaces = \App\Models\Workspace::where('user_id', Auth::id())->get();
    $activeWorkspace = session('active_workspace_id');
@endphp

<x-layouts.app>

    @include('layouts.navbar')

    <main class="max-w-7xl mx-auto px-6 py-10">

        {{ $slot }}

    </main>

</x-layouts.app>
# Opened Files
## File Name
resources\css\app.css
## File Content
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

@tailwind base;
@tailwind components;
@tailwind utilities;

/* ===================================================
   TASKFLOW DESIGN SYSTEM
=================================================== */

:root{

    --bg:#09090B;
    --bg2:#111827;

    --glass:rgba(255,255,255,.05);

    --border:rgba(255,255,255,.08);

    --text:#F8FAFC;

    --muted:#94A3B8;

    --primary:#4F46E5;

    --primary2:#6366F1;

    --glow:#60A5FA;

}

/* ===================================================
   GLOBAL
=================================================== */

*{

    margin:0;

    padding:0;

    box-sizing:border-box;

}

html{

    scroll-behavior:smooth;

}

body{

    font-family:'Plus Jakarta Sans',sans-serif;

    background:var(--bg);

    color:var(--text);

    overflow-x:hidden;

    position:relative;

}

/* ===================================================
   BACKGROUND
=================================================== */

body::before{

    content:"";

    position:fixed;

    inset:0;

    background:

    radial-gradient(circle at 20% 20%,rgba(59,130,246,.12),transparent 30%),

    radial-gradient(circle at 80% 10%,rgba(99,102,241,.10),transparent 30%),

    radial-gradient(circle at 50% 90%,rgba(168,85,247,.08),transparent 40%);

    z-index:-2;

}

body::after{

    content:"";

    position:fixed;

    inset:0;

    background-image:

    linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),

    linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);

    background-size:60px 60px;

    z-index:-1;

}

/* ===================================================
   NAVBAR
=================================================== */

.navbar-glass{

    background:rgba(9,9,11,.55);

    -webkit-backdrop-filter:blur(22px);
    backdrop-filter:blur(22px);

    border-bottom:1px solid rgba(255,255,255,.05);

}

/* ===================================================
   GLASS
=================================================== */

.glass{

    background:rgba(255,255,255,.05);

    -webkit-backdrop-filter:blur(24px);
    backdrop-filter:blur(24px);

    border:1px solid rgba(255,255,255,.08);

}

.glass-card{

    background:rgba(255,255,255,.05);

    -webkit-backdrop-filter:blur(22px);
    backdrop-filter:blur(22px);

    border:1px solid rgba(255,255,255,.08);

    border-radius:28px;

    transition:.4s;

}

.glass-card:hover{

    transform:translateY(-8px);

    border-color:rgba(99,102,241,.35);

    box-shadow:

    0 0 80px rgba(99,102,241,.18);

}

/* ===================================================
   BUTTON
=================================================== */

.btn-primary{

    background:linear-gradient(135deg,#4F46E5,#3B82F6);

    color:white;

    padding:16px 34px;

    border-radius:16px;

    transition:.35s;

    display:inline-flex;

    align-items:center;

    justify-content:center;

}

.btn-primary:hover{

    transform:translateY(-3px);

    box-shadow:

    0 15px 40px rgba(59,130,246,.35);

}

.btn-secondary{

    background:rgba(255,255,255,.05);

    border:1px solid rgba(255,255,255,.08);

    color:white;

    padding:16px 34px;

    border-radius:16px;

    transition:.35s;

}

.btn-secondary:hover{

    background:rgba(255,255,255,.08);

}

.btn-light{

    background:white;

    color:#111827;

    padding:16px 34px;

    border-radius:16px;

    display:inline-flex;

    align-items:center;

    justify-content:center;

    font-weight:700;

    transition:.35s;

}

.btn-light:hover{

    transform:translateY(-3px);

    background:#F8FAFC;

    box-shadow:

    0 15px 40px rgba(255,255,255,.15);

}
/* ===================================================
   TEXT
=================================================== */

.gradient-text{

    background:linear-gradient(
        90deg,
        #60A5FA,
        #818CF8,
        #A78BFA
    );

    background-clip:text;
    -webkit-background-clip:text;

    color:transparent;

}

.section-title{

    font-size:3rem;

    font-weight:800;

}

.section-subtitle{

    color:var(--muted);

    line-height:1.8;

}

/* ===================================================
   GLOW
=================================================== */

.glow{

    box-shadow:

    0 0 80px rgba(99,102,241,.25);

}

.glow{

    animation:glowPulse 3s ease infinite;

}

.blur-circle{

    position:absolute;

    width:500px;

    height:500px;

    border-radius:9999px;

    filter:blur(120px);

    opacity:.25;

    pointer-events:none;

}

/* ===================================================
   HERO
=================================================== */

.hero-title{

    opacity:1;

}

.hero-text{

    opacity:1;

}

.hero-image{

    opacity:1;

}
.hero-dashboard{
    width:100%;
    height:650px;

    display:flex;
    justify-content:center;
    align-items:center;

    overflow:hidden;
}

#robot3d{
    width:100%;
    height:100%;
}

/* ===================================================
   CARD
=================================================== */

.card-hover{

    transition:.35s;

}

.card-hover:hover{

    transform:translateY(-8px);

}

/* ===================================================
   REVEAL
=================================================== */

.reveal{

    opacity:0;

    transform:translateY(60px);

}

.reveal-left{

    opacity:0;

    transform:translateX(-60px);

}

.reveal-right{

    opacity:0;

    transform:translateX(60px);

}

/* ===================================================
   FLOATING
=================================================== */

@keyframes floating{

    0%{

        transform:translateY(0px);

    }

    50%{

        transform:translateY(-15px);

    }

    100%{

        transform:translateY(0px);

    }

}

.floating{

    animation:floating 5s ease-in-out infinite;

}

/* ===================================================
   SCROLLBAR
=================================================== */

::-webkit-scrollbar{

    width:10px;

}

::-webkit-scrollbar-thumb{

    background:#3B82F6;

    border-radius:999px;

}

::-webkit-scrollbar-track{

    background:#09090B;

}

.hero-image{

    transform-style:preserve-3d;

    perspective:1200px;

}

.hero-image:hover{

    transform:
        rotateX(6deg)
        rotateY(-6deg)
        scale(1.03);

}
@keyframes glowPulse{

    0%{

        box-shadow:
        0 0 30px rgba(99,102,241,.20);

    }

    50%{

        box-shadow:
        0 0 90px rgba(99,102,241,.45);

    }

    100%{

        box-shadow:
        0 0 30px rgba(99,102,241,.20);

    }

}

#robot3d{
    position:relative;
    isolation:isolate;
}

#robot3d::before{

    content:"";

    position:absolute;

    inset:18%;

    pointer-events:none;

    border-radius:50%;

    background:
        radial-gradient(circle,
            rgba(79,124,255,.12) 0%,
            rgba(99,102,241,.07) 35%,
            rgba(168,85,247,.03) 60%,
            transparent 80%
        );

    filter:blur(90px);

    animation:robotGlow 6s ease-in-out infinite;

    z-index:-1;
}


@keyframes robotGlow{

    0%{
        opacity:.45;
        transform:scale(1);
    }

    50%{
        opacity:.7;
        transform:scale(1.06);
    }

    100%{
        opacity:.45;
        transform:scale(1);
    }

}

/* SaaS Page Transition */

::view-transition-old(root),
::view-transition-new(root) {
    animation-duration: 220ms;
}


::view-transition-old(root) {
    animation: fade-out 220ms ease forwards;
}


::view-transition-new(root) {
    animation: fade-in 220ms ease forwards;
}


@keyframes fade-out {

    from {
        opacity: 1;
    }

    to {
        opacity: 0;
    }

}


@keyframes fade-in {

    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }

}
# Opened Files
## File Name
resources\views\auth\login.blade.php
## File Content
<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

# Opened Files
## File Name
resources\views\auth\reset-password.blade.php
## File Content
<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

# Opened Files
## File Name
resources\views\auth\forgot-password.blade.php
## File Content
<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

