<x-app-layout>

    <div class="max-w-7xl mx-auto py-8">

        <div class="flex justify-between items-center mb-8">

            <div>

                <h1 class="text-3xl font-bold">
                    {{ $project->name }}
                </h1>

                <p class="text-gray-500 mt-2">
                    {{ $project->description ?? 'No description.' }}
                </p>

            </div>

            <a href="{{ route('tasks.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg">

                + New Task

            </a>

        </div>

        <div class="bg-white rounded-xl shadow p-6 mb-8">

            <div class="grid grid-cols-3 gap-6">

                <div>

                    <p class="text-gray-500 text-sm">
                        Status
                    </p>

                    <p class="font-semibold text-lg">
                        {{ ucfirst($project->status) }}
                    </p>

                </div>

                <div>

                    <p class="text-gray-500 text-sm">
                        Workspace
                    </p>

                    <p class="font-semibold text-lg">
                        {{ $project->workspace->name }}
                    </p>

                </div>

                <div>

                    <p class="text-gray-500 text-sm">
                        Total Tasks
                    </p>

                    <p class="font-semibold text-lg">
                        {{ $project->tasks->count() }}
                    </p>

                </div>

            </div>

        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <div class="px-6 py-4 border-b">

                <h2 class="text-xl font-bold">

                    Task List

                </h2>

            </div>

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="text-left px-6 py-4">
                            Task
                        </th>

                        <th class="text-left px-6 py-4">
                            Status
                        </th>

                        <th class="text-left px-6 py-4">
                            Deadline
                        </th>

                        <th class="text-center px-6 py-4">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($project->tasks as $task)

                    <tr class="border-t hover:bg-gray-50">

                        <td class="px-6 py-4">

                            {{ $task->title }}

                        </td>

                        <td class="px-6 py-4">

                            {{ ucfirst($task->status) }}

                        </td>

                        <td class="px-6 py-4">

                            {{ $task->deadline }}

                        </td>

                        <td class="px-6 py-4 text-center">

                            <a href="{{ route('tasks.show', $task->id) }}"
                               class="text-indigo-600 font-semibold">

                                View

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-10 text-gray-500">

                            Belum ada task.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>