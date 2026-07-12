<x-app-layout>

<div class="max-w-5xl mx-auto py-10">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <div>

            <h1 class="text-3xl font-bold text-white">
                {{ $task->title }}
            </h1>

            <p class="text-gray-400 mt-2">
                View detailed information about this task.
            </p>

        </div>

        <a href="{{ route('tasks.edit', $task->id) }}"
           class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white shadow-lg hover:scale-105 transition">

            ✏ Edit Task

        </a>

    </div>

    {{-- Detail Card --}}
    <div class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl shadow-xl p-8">

        <div class="grid md:grid-cols-2 gap-8">

            {{-- Description --}}
            <div>

                <h3 class="text-sm uppercase tracking-wider text-gray-500 mb-3">
                    Description
                </h3>

                <p class="text-white leading-7">
                    {{ $task->description ?? 'No description.' }}
                </p>

            </div>

            {{-- Status --}}
            <div>

                <h3 class="text-sm uppercase tracking-wider text-gray-500 mb-3">
                    Status
                </h3>

                @if($task->status == 'todo')

                    <span class="px-3 py-1 rounded-full bg-yellow-500/20 border border-yellow-500/30 text-yellow-300 text-sm">

                        Todo

                    </span>

                @elseif($task->status == 'doing')

                    <span class="px-3 py-1 rounded-full bg-blue-500/20 border border-blue-500/30 text-blue-300 text-sm">

                        In Progress

                    </span>

                @else

                    <span class="px-3 py-1 rounded-full bg-green-500/20 border border-green-500/30 text-green-300 text-sm">

                        Done

                    </span>

                @endif

            </div>

            {{-- Deadline --}}
            <div>

                <h3 class="text-sm uppercase tracking-wider text-gray-500 mb-3">
                    Deadline
                </h3>

                <p class="text-white">

                    {{ $task->deadline
                        ? \Carbon\Carbon::parse($task->deadline)->format('d M Y')
                        : '-' }}

                </p>

            </div>

            {{-- Project --}}
            <div>

                <h3 class="text-sm uppercase tracking-wider text-gray-500 mb-3">
                    Project
                </h3>

                <p class="text-white">

                    {{ $task->project->name }}

                </p>

            </div>

            {{-- Workspace --}}
            <div>

                <h3 class="text-sm uppercase tracking-wider text-gray-500 mb-3">
                    Workspace
                </h3>

                <p class="text-white">

                    {{ $task->project->workspace->name }}

                </p>

            </div>

            {{-- Created --}}
            <div>

                <h3 class="text-sm uppercase tracking-wider text-gray-500 mb-3">
                    Created At
                </h3>

                <p class="text-white">

                    {{ $task->created_at->format('d M Y H:i') }}

                </p>

            </div>

        </div>

    </div>

    {{-- Bottom Action --}}
    <div class="mt-8 flex flex-wrap gap-3">

        <a href="{{ route('tasks.index') }}"
           class="px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition">

            ← Back to Tasks

        </a>

        <a href="{{ route('projects.show', $task->project_id) }}"
           class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white hover:scale-105 transition">

            📂 View Project

        </a>

    </div>

</div>

</x-app-layout>