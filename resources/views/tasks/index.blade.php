<x-app-layout>

<div class="max-w-7xl mx-auto py-10" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8 animate-fade-in-up stagger-1">

        <div>

            <h1 class="text-3xl font-bold text-white">
                📝 Task List
            </h1>

            <p class="text-gray-400 mt-1">
                Manage all your tasks.
            </p>

        </div>

        <div class="flex flex-col sm:flex-row gap-3">

            <a href="{{ route('dashboard') }}"
               class="px-5 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition btn-press animate-fade-in-up stagger-2">

                ← Dashboard

            </a>

            <a href="{{ route('tasks.create') }}"
               class="px-5 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white shadow-lg hover:scale-105 transition btn-press animate-fade-in-up stagger-3">

                + Create Task

            </a>

        </div>

    </div>

    {{-- Success --}}
    @if(session('success'))

        <div class="mb-6 rounded-xl bg-green-500/20 border border-green-500/30 text-green-300 px-5 py-4 animate-fade-in-down">

            {{ session('success') }}

        </div>

    @endif

    {{-- Premium Filter --}}
    @if(Auth::user()->is_premium)

    <form method="GET"
          action="{{ route('tasks.index') }}"
          class="mb-8 animate-fade-in-up stagger-3">

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search task..."
                class="bg-[#111827]/80 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder:text-gray-500 focus:outline-none focus:border-indigo-500">

            <select
                name="status"
                class="bg-[#111827]/80 border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">

                <option value="">All Status</option>

                <option value="todo"
                    {{ request('status') == 'todo' ? 'selected' : '' }}>
                    Todo
                </option>

                <option value="doing"
                    {{ request('status') == 'doing' ? 'selected' : '' }}>
                    In Progress
                </option>

                <option value="done"
                    {{ request('status') == 'done' ? 'selected' : '' }}>
                    Done
                </option>

            </select>

            <select
                name="project"
                class="bg-[#111827]/80 border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">

                <option value="">
                    All Projects
                </option>

                @foreach($projects as $project)

                    <option
                        value="{{ $project->id }}"
                        {{ request('project') == $project->id ? 'selected' : '' }}>

                        {{ $project->name }}

                    </option>

                @endforeach

            </select>

            <button
                type="submit"
                class="rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white font-semibold hover:scale-105 transition">

                🔍 Filter

            </button>

        </div>

    </form>

    @else

    <div class="mb-8 bg-[#111827]/80 border border-indigo-500/30 rounded-2xl p-6 backdrop-blur-xl">

        <h3 class="text-lg font-bold text-white">
            🔒 Advanced Search & Filter
        </h3>

        <p class="text-gray-400 mt-2">
            Search tasks by keyword, project, and status with Premium.
        </p>

        <a href="{{ route('pricing.index') }}"
           class="inline-block mt-5 px-5 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white hover:scale-105 transition">

            ⭐ Upgrade Premium

        </a>

    </div>

    @endif

    {{-- Table --}}
    <div class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl overflow-hidden shadow-xl overflow-x-auto animate-fade-in-up stagger-4">

        <table class="w-full">

            <thead class="bg-white/5 border-b border-gray-700">

                <tr>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Title
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Project
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Status
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Deadline
                    </th>

                    <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-gray-300 font-semibold">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($tasks as $task)

                <tr class="border-t border-gray-700 hover:bg-white/5 transition animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.03 }}s;">

                    <td class="px-4 py-3 sm:px-6 sm:py-4 font-semibold text-white">
                        {{ $task->title }}
                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4 text-gray-400">
                        {{ $task->project->name ?? '-' }}
                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4">

                        @if($task->status == 'todo')

                            <span class="px-3 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">
                                Todo
                            </span>

                        @elseif($task->status == 'doing')

                            <span class="px-3 py-1 rounded-full text-xs bg-blue-500/20 text-blue-300 border border-blue-500/30">
                                In Progress
                            </span>

                        @elseif($task->status == 'done')

                            <span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-300 border border-green-500/30">
                                Done
                            </span>

                        @else

                            <span class="text-gray-400">
                                {{ $task->status }}
                            </span>

                        @endif

                    </td>

                    <td class="px-4 py-3 sm:px-6 sm:py-4">
                    
                    @if($task->deadline)

    <div class="font-medium text-white">
        {{ $task->deadline->format('d M Y') }}
    </div>

    @php
        $today = now()->startOfDay();
        $deadline = $task->deadline->copy()->startOfDay();
    @endphp

    @if($deadline->lt($today))

        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs bg-red-500/20 text-red-300 border border-red-500/30">
            🔴 Overdue
        </span>

        <div class="text-xs text-red-400 mt-2">
            {{ $deadline->diffInDays($today) }}
            day{{ $deadline->diffInDays($today) > 1 ? 's' : '' }}
            late
        </div>

    @elseif($deadline->equalTo($today))

        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">
            🟡 Due Today
        </span>

        <div class="text-xs text-yellow-400 mt-2">
            Finish it today
        </div>

    @elseif($deadline->equalTo($today->copy()->addDay()))

        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">
            🟡 Due Soon
        </span>

        <div class="text-xs text-yellow-400 mt-2">
            Tomorrow
        </div>

    @else

        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-300 border border-green-500/30">
            🟢 On Time
        </span>

        <div class="text-xs text-green-400 mt-2">
            {{ $today->diffInDays($deadline) }}
            day{{ $today->diffInDays($deadline) > 1 ? 's' : '' }}
            left
        </div>

    @endif

@else

    <span class="text-gray-500">
        -
    </span>

@endif

</td>

<td class="px-4 py-3 sm:px-6 sm:py-4">
 
    <div class="flex items-center gap-2">

        <a href="{{ route('tasks.show', $task->id) }}"
           class="px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 hover:bg-sky-500/30 transition btn-press">

            View

        </a>

        <a href="{{ route('tasks.edit', $task->id) }}"
           class="px-3 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 hover:bg-indigo-500/30 transition btn-press">

            Edit

        </a>

        <form action="{{ route('tasks.destroy', $task->id) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                onclick="return confirm('Delete task?')"
                class="px-3 py-1 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 transition btn-press">

                Delete

            </button>

        </form>

    </div>

</td>

</tr>

@empty

<tr>

    <td colspan="5"
        class="py-12 text-center text-gray-400">

        No tasks found.

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</x-app-layout>
