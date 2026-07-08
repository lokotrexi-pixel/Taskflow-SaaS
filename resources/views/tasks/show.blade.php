<x-app-layout>

    <div class="max-w-5xl mx-auto py-8">

        <div class="flex justify-between items-center mb-8">

            <div>

                <h1 class="text-3xl font-bold">
                    {{ $task->title }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Detail informasi task.
                </p>

            </div>

            <a href="{{ route('tasks.edit', $task->id) }}"
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-lg">

                Edit Task

            </a>

        </div>

        <div class="bg-white rounded-xl shadow">

            <div class="grid grid-cols-2 gap-8 p-8">

                <div>

                    <h3 class="text-gray-500 text-sm mb-2">

                        Description

                    </h3>

                    <p class="text-lg">

                        {{ $task->description ?? 'No description.' }}

                    </p>

                </div>

                <div>

                    <h3 class="text-gray-500 text-sm mb-2">

                        Status

                    </h3>

                    <span class="inline-block px-3 py-1 rounded-lg bg-blue-100 text-blue-700 font-semibold">

                        {{ ucfirst($task->status) }}

                    </span>

                </div>

                <div>

                    <h3 class="text-gray-500 text-sm mb-2">

                        Deadline

                    </h3>

                    <p class="text-lg">

                        {{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('d M Y') : '-' }}

                    </p>

                </div>

                <div>

                    <h3 class="text-gray-500 text-sm mb-2">

                        Project

                    </h3>

                    <p class="text-lg">

                        {{ $task->project->name }}

                    </p>

                </div>

                <div>

                    <h3 class="text-gray-500 text-sm mb-2">

                        Workspace

                    </h3>

                    <p class="text-lg">

                        {{ $task->project->workspace->name }}

                    </p>

                </div>

                <div>

                    <h3 class="text-gray-500 text-sm mb-2">

                        Created At

                    </h3>

                    <p class="text-lg">

                        {{ $task->created_at->format('d M Y H:i') }}

                    </p>

                </div>

            </div>

        </div>

        <div class="mt-8 flex gap-3">

            <a href="{{ route('tasks.index') }}"
                class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-3 rounded-lg">

                ← Back to Tasks

            </a>

            <a href="{{ route('projects.show', $task->project_id) }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg">

                View Project

            </a>

        </div>

    </div>

</x-app-layout>