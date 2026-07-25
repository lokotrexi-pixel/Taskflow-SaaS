<x-app-layout>

<div class="max-w-7xl mx-auto py-10" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8 animate-fade-in-up stagger-1">

        <div>
            <h1 class="text-3xl font-bold text-white">
                Workspaces
            </h1>

            <p class="text-gray-400 mt-1">
                Manage all your workspaces.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">

            <a href="{{ route('dashboard') }}"
               class="px-5 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition btn-press">

                ← Dashboard

            </a>

            <a href="{{ route('workspaces.create') }}"
               class="px-5 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white shadow-lg hover:scale-105 transition btn-press">

                + New Workspace

            </a>

        </div>

    </div>

    {{-- Table --}}
    <div class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl overflow-hidden shadow-xl overflow-x-auto animate-fade-in-up stagger-2">

        <table class="w-full">

            <thead class="bg-white/5 border-b border-gray-700">

                <tr>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Name
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Description
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Plan
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Created
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($workspaces as $workspace)

                <tr class="border-t border-gray-700 hover:bg-white/5 transition animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.04 }}s;">

                    <td class="px-4 py-3 sm:px-6 sm:py-4 font-semibold text-white">
                        {{ $workspace->name }}
                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4 text-gray-400">
                        {{ $workspace->description ?? '-' }}
                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4">

                        @if($workspace->is_premium)

                            @if(auth()->user()->is_premium)

                                <span class="px-3 py-1 rounded-full text-xs bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                    ⭐ Premium
                                </span>

                            @else

                                <span class="px-3 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">
                                    🔒 Locked
                                </span>

                            @endif

                        @else

                            <span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-300 border border-green-500/30">
                                Basic
                            </span>

                        @endif

                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4 text-gray-400">
                        {{ $workspace->created_at->format('d M Y') }}
                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4">

                        @if($workspace->is_premium && !auth()->user()->is_premium)

                            <a href="{{ route('pricing.index') }}"
                               class="text-yellow-400 hover:text-yellow-300 font-semibold">

                                🔒 Upgrade

                            </a>

                        @else

                            <div class="flex items-center gap-2">

                                <a href="{{ route('workspaces.edit', $workspace->id) }}"
                                   class="px-3 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 hover:bg-indigo-500/30 transition btn-press">

                                    Edit

                                </a>

                                <form method="POST"
                                      action="{{ route('workspaces.destroy', $workspace->id) }}">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Delete workspace?')"
                                        class="px-3 py-1 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 transition btn-press">

                                        Delete

                                    </button>

                                </form>

                            </div>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5"
                        class="py-10 text-center text-gray-400">

                        No workspace found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>
