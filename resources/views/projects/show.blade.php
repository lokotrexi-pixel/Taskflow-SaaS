<x-app-layout>

<div class="max-w-7xl mx-auto py-10" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8 animate-fade-in-up stagger-1">

        <div>

            <h1 class="text-3xl font-bold text-white">
                {{ $project->name }}
            </h1>

            <p class="text-gray-400 mt-2">
                {{ $project->description ?? 'No description.' }}
            </p>

        </div>

        <a href="{{ route('tasks.create') }}"
           class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white hover:scale-105 transition">

            + New Task

        </a>

    </div>

    {{-- Info --}}
    <div class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl shadow-xl p-8 mb-8 animate-fade-in-up stagger-2">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            <div>

                <p class="text-sm text-gray-500 uppercase">
                    Status
                </p>

                @if($project->status=='active')

                    <span class="inline-block mt-3 px-3 py-1 rounded-full bg-green-500/20 border border-green-500/30 text-green-300">

                        Active

                    </span>

                @else

                    <span class="inline-block mt-3 px-3 py-1 rounded-full bg-gray-500/20 border border-gray-500/30 text-gray-300">

                        Archived

                    </span>

                @endif

            </div>

            <div>

                <p class="text-sm text-gray-500 uppercase">
                    Workspace
                </p>

                <p class="text-white mt-3">

                    {{ $project->workspace->name }}

                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500 uppercase">
                    Total Tasks
                </p>

                <p class="text-3xl font-bold text-indigo-400 mt-2">

                    {{ $project->tasks->count() }}

                </p>

            </div>

        </div>

    </div>

    {{-- Task List --}}
    <div class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl overflow-hidden shadow-xl overflow-x-auto animate-fade-in-up stagger-3">

        <div class="px-6 py-5 border-b border-gray-700">

            <h2 class="text-xl font-bold text-white">

                Task List

            </h2>

        </div>

        <table class="w-full">

            <thead class="bg-white/5">

                <tr>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300">
                        Task
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300">
                        Status
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300">
                        Deadline
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-center text-gray-300">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($project->tasks as $task)

                <tr class="border-t border-gray-700 hover:bg-white/5 transition">

                    <td class="px-4 py-3 sm:px-6 sm:py-4 text-white">

                        {{ $task->title }}

                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4 text-gray-300">

                        {{ ucfirst($task->status) }}

                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4 text-gray-400">

                        {{ $task->deadline ?? '-' }}

                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4 text-center">

                        <a href="{{ route('tasks.show',$task->id) }}"
                           class="px-3 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 hover:bg-indigo-500/30 transition">

                            View

                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        class="py-10 text-center text-gray-400">

                        No task available.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-8">

        <a href="{{ route('projects.index') }}"
           class="px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition">

            ← Back to Projects

        </a>

    </div>

</div>

</x-app-layout>
