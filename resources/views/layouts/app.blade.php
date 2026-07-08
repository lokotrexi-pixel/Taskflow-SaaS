<head>
    <meta charset="UTF-8">

    <title>TaskFlow SaaS</title>

    <script src="https://cdn.tailwindcss.com"></script>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-gray-100">

<div class="bg-white shadow">

    <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">

        <!-- Logo -->
        <div class="text-xl font-bold">
            <a href="{{ route('dashboard') }}">
                TaskFlow SaaS
            </a>
        </div>

        <!-- Right Menu -->
        <div class="flex items-center gap-4">

            @php
                $workspaces = \App\Models\Workspace::where('user_id', Auth::id())->get();
                $activeWorkspaceId = session('active_workspace_id');
            @endphp

            <!-- Workspace Switch -->
            <form method="POST" action="{{ route('workspace.switch') }}">
                @csrf

                <select
                    name="workspace_id"
                    onchange="this.form.submit()"
                    class="border rounded px-3 py-1 text-sm">

                    @foreach($workspaces as $ws)
                        <option
                            value="{{ $ws->id }}"
                            {{ $activeWorkspaceId == $ws->id ? 'selected' : '' }}>
                            {{ $ws->name }}
                        </option>
                    @endforeach

                </select>

            </form>

            <!-- User -->
            <span class="text-sm text-gray-700">
                {{ Auth::user()->name }}
            </span>

            <a
                href="{{ route('profile.edit') }}"
                class="text-blue-600 hover:underline text-sm">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">

                    Logout

                </button>
            </form>

        </div>

    </div>

</div>

<main class="p-6">
    {{ $slot }}
</main>

</body>
</html>