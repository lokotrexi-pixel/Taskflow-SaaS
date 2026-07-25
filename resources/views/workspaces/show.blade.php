<x-app-layout>

    <div class="max-w-7xl mx-auto py-8" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

        <div class="flex flex-col md:flex-row justify-between items-center mb-8 animate-fade-in-up stagger-1">

            <div>

                <h1 class="text-3xl font-bold">
                    {{ $workspace->name }}
                </h1>

                <p class="text-gray-500 mt-2">
                    {{ $workspace->description ?? 'No description.' }}
                </p>

        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-8 animate-fade-in-up stagger-2">

            <div class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-xl p-6 text-center">

                <p class="text-gray-400 text-sm">Projects</p>

                <p class="text-3xl font-bold text-white mt-2">
                    {{ $workspace->projects->count() }}
                </p>

            </div>

            <div class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-xl p-6 text-center">

                <p class="text-gray-400 text-sm">Active</p>

                <p class="text-3xl font-bold text-green-400 mt-2">
                    {{ $workspace->projects->where('status', 'active')->count() }}
                </p>

            </div>

            <div class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-xl p-6 text-center">

                <p class="text-gray-400 text-sm">Archived</p>

                <p class="text-3xl font-bold text-gray-400 mt-2">
                    {{ $workspace->projects->where('status', 'archived')->count() }}
                </p>

            </div>

            <div class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-xl p-6 text-center">

                <p class="text-gray-400 text-sm">Tasks</p>

                <p class="text-3xl font-bold text-indigo-400 mt-2">
                    {{ $workspace->projects->sum(fn($p) => $p->tasks->count()) }}
                </p>

            </div>

        </div>

        {{-- Projects Table --}}

            <a href="{{ route('projects.create') }}"
               class="bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700 btn-press animate-fade-in-up stagger-3">

                + New Project

            </a>

        </div>

        <div class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl shadow-xl overflow-hidden overflow-x-auto animate-fade-in-up stagger-4">

            <table class="w-full">

                <thead class="bg-white/5 border-b border-gray-700">

                    <tr>

                        <th class="text-left px-4 py-3 sm:px-6 sm:py-4 text-gray-300 font-semibold">
                            Project
                        </th>

                        <th class="text-left px-4 py-3 sm:px-6 sm:py-4 text-gray-300 font-semibold">
                            Status
                        </th>

                        <th class="text-center px-4 py-3 sm:px-6 sm:py-4 text-gray-300 font-semibold">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($workspace->projects as $project)

                    <tr class="border-t border-gray-700 hover:bg-white/5 transition">

                        <td class="px-4 py-3 sm:px-6 sm:py-4 text-white">
                            {{ $project->name }}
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

                        <td class="px-4 py-3 sm:px-6 sm:py-4 text-center">

                            <a
                                href="{{ route('projects.show',$project->id) }}"
                                class="px-3 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 hover:bg-indigo-500/30 transition">

                                View

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3" class="py-10 text-center text-gray-400">

                            No projects yet.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>
