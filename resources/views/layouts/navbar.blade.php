<nav class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-8">

    {{-- Search --}}
    <div>
        <input
            type="text"
            placeholder="Search..."
            class="w-80 border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div class="flex items-center gap-6">

        {{-- Workspace Switcher --}}
        <form action="{{ route('workspace.switch') }}" method="POST">
            @csrf

            <select
                name="workspace_id"
                onchange="this.form.submit()"
                class="border rounded-xl px-4 py-2 text-sm font-medium bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">

                @forelse($navbarWorkspaces as $workspace)

                    <option
                        value="{{ $workspace->id }}"
                        {{ $activeWorkspace == $workspace->id ? 'selected' : '' }}>

                        {{ $workspace->is_premium ? '⭐' : '🟢' }}
                        {{ $workspace->name }}

                    </option>

                @empty

                    <option disabled>
                        No Workspace
                    </option>

                @endforelse

            </select>
        </form>

        {{-- Notification --}}
        <button
            class="text-xl hover:scale-110 transition"
            title="Notifications">
            🔔
        </button>

        {{-- User --}}
        <div class="text-right">

            <p class="font-semibold">
                {{ Auth::user()->name }}
            </p>

            <p class="text-sm text-gray-500">
                {{ Auth::user()->email }}
            </p>

        </div>

    </div>

</nav>