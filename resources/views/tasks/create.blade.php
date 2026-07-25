<x-app-layout>

<div class="max-w-4xl mx-auto py-10" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

    <div class="mb-8 animate-fade-in-up stagger-1">

        <h1 class="text-3xl font-bold text-white">
            ➕ Create Task
        </h1>

        <p class="text-gray-400 mt-2">
            Create a new task for your project.
        </p>

    </div>

    @if($projects->isEmpty())

        <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-2xl p-8 animate-fade-in-up stagger-2">

            <h2 class="text-2xl font-bold text-yellow-300 mb-3">
                ⚠ No Project Found
            </h2>

            <p class="text-gray-300 mb-6">
                You need to create a project before adding a task.
            </p>

            <div class="flex flex-col sm:flex-row gap-3">

                <a href="{{ route('projects.create') }}"
                   class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white hover:scale-105 transition">

                    + Create Project

                </a>

                <a href="{{ route('tasks.index') }}"
                   class="px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition">

                    Cancel

                </a>

            </div>

        </div>

    @else

    <form
        method="POST"
        action="{{ route('tasks.store') }}"
        class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl shadow-xl p-8 animate-fade-in-up stagger-3">

        @csrf

        <div class="mb-6">

            <label class="block text-gray-300 mb-2">

                Project

            </label>

            <select
                name="project_id"
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">

                @foreach($projects as $project)

                    <option value="{{ $project->id }}">

                        {{ $project->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-6">

            <label class="block text-gray-300 mb-2">

                Task Title

            </label>

            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
                required
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">

        </div>

        <div class="mb-6">

            <label class="block text-gray-300 mb-2">

                Description

            </label>

            <textarea
                name="description"
                rows="5"
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">{{ old('description') }}</textarea>

        </div>

        <div class="mb-6">

            <label class="block text-gray-300 mb-2">

                Status

            </label>

            <select
                name="status"
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">

                <option value="todo">
                    Todo
                </option>

                <option value="doing">
                    In Progress
                </option>

                <option value="done">
                    Done
                </option>

            </select>

        </div>

        <div class="mb-8">

            <label class="block text-gray-300 mb-2">

                Deadline

            </label>

            <input
                type="date"
                name="deadline"
                value="{{ old('deadline') }}"
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">

        </div>

        <div class="flex flex-col sm:flex-row gap-3">

            <button
                type="submit"
                class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white shadow-lg hover:scale-105 transition btn-press">

                🚀 Create Task

            </button>

            <a href="{{ route('tasks.index') }}"
               class="px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition btn-press">

                Cancel

            </a>

        </div>

    </form>

    @endif

</div>

</x-app-layout>
