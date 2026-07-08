<aside class="w-64 min-h-screen bg-slate-900 text-white fixed left-0 top-0">

    <div class="p-6 border-b border-slate-800">

        <h1 class="text-2xl font-bold text-indigo-400">
            TaskFlow
        </h1>

        <p class="text-sm text-slate-400 mt-1">
            Project Management SaaS
        </p>

    </div>

    <nav class="mt-6">

        <a href="{{ route('dashboard') }}"
           class="block px-6 py-3 hover:bg-slate-800 transition">

            📊 Dashboard

        </a>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800 transition">

            📁 Workspace

        </a>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800 transition">

            📂 Projects

        </a>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800 transition">

            ✅ Tasks

        </a>

        <a href="{{ route('profile.edit') }}"
           class="block px-6 py-3 hover:bg-slate-800 transition">

            👤 Profile

        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                class="w-full text-left px-6 py-3 hover:bg-red-600 transition">

                🚪 Logout

            </button>

        </form>

    </nav>

</aside>