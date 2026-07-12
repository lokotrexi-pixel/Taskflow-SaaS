<aside class="w-64 min-h-screen bg-slate-900 text-white fixed left-0 top-0">

    <div class="p-6 border-b border-slate-800">

    <h1 class="text-2xl font-extrabold tracking-wide">
        <span class="text-white">
            Task
        </span>

        <span class="text-indigo-400">
            Flow
        </span>
    </h1>

    <p class="text-sm text-slate-400 mt-1">
        Project Management SaaS
    </p>

</div>

    <nav class="mt-6">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="block px-6 py-3 transition hover:bg-slate-800 {{ request()->routeIs('dashboard') ? 'bg-slate-800 border-r-4 border-indigo-500' : '' }}">

            📊 Dashboard

        </a>


        {{-- Workspace --}}
        <a href="{{ route('workspaces.index') }}"
           class="block px-6 py-3 transition hover:bg-slate-800 {{ request()->routeIs('workspaces.*') ? 'bg-slate-800 border-r-4 border-indigo-500' : '' }}">

            📁 Workspace

        </a>


        {{-- Projects --}}
        <a href="{{ route('projects.index') }}"
           class="block px-6 py-3 transition hover:bg-slate-800 {{ request()->routeIs('projects.*') ? 'bg-slate-800 border-r-4 border-indigo-500' : '' }}">

            📂 Projects

        </a>


        {{-- Tasks --}}
        <a href="{{ route('tasks.index') }}"
           class="block px-6 py-3 transition hover:bg-slate-800 {{ request()->routeIs('tasks.*') ? 'bg-slate-800 border-r-4 border-indigo-500' : '' }}">

            ✅ Tasks

        </a>


        {{-- Calendar (Premium) --}}
        @if(Auth::user()->is_premium)

            <a href="{{ route('calendar.index') }}"
               class="block px-6 py-3 transition hover:bg-slate-800 {{ request()->routeIs('calendar.*') ? 'bg-slate-800 border-r-4 border-indigo-500' : '' }}">

                📅 Calendar

            </a>

        @else

            <a href="{{ route('pricing.index') }}"
               class="block px-6 py-3 text-slate-400 transition hover:bg-slate-800">

                🔒 Calendar

            </a>

        @endif


        {{-- Profile --}}
        <a href="{{ route('profile.edit') }}"
           class="block px-6 py-3 transition hover:bg-slate-800 {{ request()->routeIs('profile.*') ? 'bg-slate-800 border-r-4 border-indigo-500' : '' }}">

            👤 Profile

        </a>


        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="w-full text-left px-6 py-3 transition hover:bg-red-600">

                🚪 Logout

            </button>
        </form>

    </nav>

</aside>