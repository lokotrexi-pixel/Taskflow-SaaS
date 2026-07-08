<x-app-layout>

<div class="max-w-7xl mx-auto py-10">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                📝 Task List
            </h1>

            <p class="text-gray-500">
                Manage all your tasks.
            </p>
        </div>

        <div class="flex gap-3">

            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">

                ← Dashboard

            </a>

            <a href="{{ route('tasks.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">

                + Create Task

            </a>

        </div>

    </div>


    @if(session('success'))

        <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">

            {{ session('success') }}

        </div>

    @endif


    <div class="bg-white shadow rounded-xl overflow-hidden">

        <table class="min-w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="text-left px-6 py-3">Title</th>

                    <th class="text-left px-6 py-3">Project</th>

                    <th class="text-left px-6 py-3">Status</th>

                    <th class="text-left px-6 py-3">Deadline</th>

                    <th class="text-left px-6 py-3">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($tasks as $task)

                    <tr class="border-t">

                        <td class="px-6 py-3 font-semibold">
                            {{ $task->title }}
                        </td>

                        <td class="px-6 py-3">
                            {{ $task->project->name ?? '-' }}
                        </td>

                        <td class="px-6 py-3">

    @if($task->status == 'todo')

        Todo

    @elseif($task->status == 'doing')

        In Progress

    @elseif($task->status == 'done')

        Done

    @else

        {{ $task->status }}

    @endif

</td>

    <td class="px-6 py-3">

@if($task->deadline)

    <div class="font-medium">
        {{ $task->deadline->format('d M Y') }}
    </div>

    @php
        $today = now()->startOfDay();
        $deadline = $task->deadline->copy()->startOfDay();
    @endphp

    @if($deadline->lt($today))

        <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
            🔴 Overdue
        </span>

        <div class="text-xs text-red-600 mt-1">
            {{ $deadline->diffInDays($today) }} day{{ $deadline->diffInDays($today) > 1 ? 's' : '' }} late
        </div>

    @elseif($deadline->equalTo($today))

        <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
            🟡 Due Today
        </span>

        <div class="text-xs text-yellow-700 mt-1">
            Finish it today
        </div>

    @elseif($deadline->equalTo($today->copy()->addDay()))

        <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
            🟡 Due Soon
        </span>

        <div class="text-xs text-yellow-700 mt-1">
            Tomorrow
        </div>

    @else

        <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
            🟢 On Time
        </span>

        <div class="text-xs text-green-600 mt-1">
            {{ $today->diffInDays($deadline) }} day{{ $today->diffInDays($deadline) > 1 ? 's' : '' }} left
        </div>

    @endif

@else

    <span class="text-gray-400">-</span>

@endif

</td>

                        <td class="px-6 py-3">

                            <div class="flex gap-3">

                                <a href="{{ route('tasks.show', $task->id) }}"
                                   class="text-indigo-600 hover:underline">

                                    View

                                </a>

                                <a href="{{ route('tasks.edit', $task->id) }}"
                                   class="text-blue-600 hover:underline">

                                    Edit

                                </a>

                                <form action="{{ route('tasks.destroy', $task->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Delete task?')"
                                        class="text-red-600 hover:underline">

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="text-center py-10 text-gray-500">

                            No tasks found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>