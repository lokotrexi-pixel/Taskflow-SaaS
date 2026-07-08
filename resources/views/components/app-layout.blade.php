<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TaskFlow SaaS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- TOP BAR -->
    <div class="bg-white shadow px-6 py-3 flex justify-between items-center">

        <div class="font-bold text-lg">
            TaskFlow SaaS
        </div>

        <!-- WORKSPACE SWITCH -->
        @php
            $workspaces = \App\Models\Workspace::where('user_id', Auth::id())->get();
            $activeWorkspaceId = session('active_workspace_id');
        @endphp

        <form method="POST" action="{{ route('workspace.switch') }}">
            @csrf

            <select name="workspace_id"
                    onchange="this.form.submit()"
                    class="border rounded px-3 py-1 text-sm">

                @foreach($workspaces as $ws)
                    <option value="{{ $ws->id }}"
                        {{ $activeWorkspaceId == $ws->id ? 'selected' : '' }}>
                        {{ $ws->name }}
                    </option>
                @endforeach

            </select>

        </form>

    </div>

    <!-- CONTENT -->
    <main class="p-6">
        {{ $slot }}
    </main>

</body>
</html>