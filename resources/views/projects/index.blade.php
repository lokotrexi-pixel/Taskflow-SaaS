<x-app-layout>

<div class="max-w-7xl mx-auto py-10" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8 animate-fade-in-up stagger-1">

        <div>

            <h1 class="text-3xl font-bold text-white">
                Projects
            </h1>

            <p class="text-gray-400 mt-1">
                Organize all your projects.
            </p>

        </div>

        <div class="flex flex-col sm:flex-row gap-3">

            <a href="{{ route('dashboard') }}"
               class="px-5 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition btn-press">

                ← Dashboard

            </a>

            <a href="{{ route('projects.create') }}"
               class="px-5 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white shadow-lg hover:scale-105 transition btn-press">

                + Create Project

            </a>

        </div>

    </div>

    {{-- Success --}}
    @if(session('success'))

        <div class="mb-6 rounded-xl bg-green-500/20 border border-green-500/30 text-green-300 px-5 py-4 animate-fade-in-down">

            {{ session('success') }}

        </div>

    @endif

    {{-- Table --}}
    <div class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl overflow-hidden shadow-xl overflow-x-auto animate-fade-in-up stagger-2">

        <table class="w-full">

            <thead class="bg-white/5 border-b border-gray-700">

                <tr>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Project
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Workspace
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Status
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($projects as $project)

                <tr class="border-t border-gray-700 hover:bg-white/5 transition">

                    <td class="px-4 py-3 sm:px-6 sm:py-4">

                            <a href="{{ route('projects.show', $project->id) }}"
                               class="font-semibold text-white hover:text-indigo-400 transition btn-press">

                            {{ $project->name }}

                        </a>

                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4 text-gray-400">

                        {{ $project->workspace->name ?? '-' }}

                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4">

                        @if($project->status == 'active')

                            <span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-300 border border-green-500/30">

                                Active

                            </span>

                        @else

                            <span class="px-3 py-1 rounded-full text-xs bg-gray-500/20 text-gray-300 border border-gray-500/30">

                                Archived

                            </span>

                        @endif

                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4">

                        <div class="flex items-center gap-2">

                            <a href="{{ route('projects.edit', $project->id) }}"
                               class="px-3 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 hover:bg-indigo-500/30 transition btn-press">

                                Edit

                            </a>

                            <form action="{{ route('projects.destroy', $project->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Delete project?')"
                                    class="px-3 py-1 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 transition btn-press">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        class="py-10 text-center text-gray-400">

                        No projects found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>
