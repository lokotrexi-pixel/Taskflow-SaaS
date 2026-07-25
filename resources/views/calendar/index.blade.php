<x-app-layout>

@php

$events = $tasks->map(function ($task) {

    return [

        'id' => $task->id,
        'title' => $task->title,
        'start' => $task->deadline,
        'project' => $task->project->name,
        'status' => ucfirst($task->status),

        'color' => match ($task->status) {
            'todo' => '#f59e0b',
            'doing' => '#3b82f6',
            default => '#10b981',
        },

    ];

});

@endphp

<div class="max-w-7xl mx-auto py-10" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8 animate-fade-in-up stagger-1">

        <div>

            <h1 class="text-3xl font-bold text-white">
                📅 Calendar
            </h1>

            <p class="text-gray-400 mt-2">
                Manage all task deadlines in calendar view.
            </p>

        </div>

        <a
            href="{{ route('tasks.index') }}"
            class="px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition btn-press">

            ← Back to Tasks

        </a>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Calendar --}}
        <div class="lg:col-span-3">

            <div class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl shadow-xl p-6">

                <div id="calendar"></div>

            </div>

        </div>

        {{-- Sidebar --}}
        <div>

            <div class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl shadow-xl p-6 animate-fade-in-up stagger-2">

                <h2 class="text-xl font-bold text-white mb-6">

                    Upcoming Deadlines ({{ $tasks->count() }})

                </h2>

                    @forelse($tasks as $task)

                    <div class="border-b border-gray-700 py-4 last:border-0 animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.05 }}s;">

                        <div class="font-semibold text-white">

                            {{ $task->title }}

                        </div>

                        <div class="text-sm text-gray-400 mt-1">

                            {{ $task->project->name }}

                        </div>

                        <div class="text-sm text-gray-300 mt-2">

                            {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}

                        </div>

                        @if($task->status=="todo")

                            <span class="mt-3 inline-block px-3 py-1 rounded-full text-xs bg-yellow-500/20 border border-yellow-500/30 text-yellow-300">

                                Todo

                            </span>

                        @elseif($task->status=="doing")

                            <span class="mt-3 inline-block px-3 py-1 rounded-full text-xs bg-blue-500/20 border border-blue-500/30 text-blue-300">

                                In Progress

                            </span>

                        @else

                            <span class="mt-3 inline-block px-3 py-1 rounded-full text-xs bg-green-500/20 border border-green-500/30 text-green-300">

                                Done

                            </span>

                        @endif

                    </div>

                @empty

                    <p class="text-gray-400">

                        No task deadline found.

                    </p>

                @endforelse

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

<script>

const calendarEvents = @js($events);

document.addEventListener('DOMContentLoaded', function () {

    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {

        initialView: 'dayGridMonth',

        displayEventTime: false,

        height: 720,

        nowIndicator: true,

        selectable: false,

        editable: false,

        headerToolbar: {

            left: 'prev,next today',

            center: 'title',

            right: 'dayGridMonth,timeGridWeek,listWeek'

        },

        events: calendarEvents,

        eventClick: function(info){

            const event = info.event;

            alert(
                "📌 " + event.title +
                "\n\nProject : " + event.extendedProps.project +
                "\nStatus  : " + event.extendedProps.status +
                "\nDeadline : " + event.start.toLocaleDateString()
            );

        },

        eventDidMount: function(info){

            info.el.style.cursor = "pointer";

        }

    });

    calendar.render();

});

</script>

<style>

.fc {

    color: white;

}

.fc-theme-standard td,
.fc-theme-standard th,
.fc-theme-standard .fc-scrollgrid {

    border-color: #374151;

}

.fc .fc-toolbar-title {

    color: white;

    font-size: 1.4rem;

    font-weight: 700;

}

.fc-button {

    background: #5B5FEF !important;

    border: none !important;

}

.fc-button:hover {

    background: #4F46E5 !important;

}

.fc-daygrid-day-number {

    color: #D1D5DB;

}

.fc-col-header-cell-cushion {

    color: white;

}

.fc-list-day-text,
.fc-list-day-side-text {

    color: white;

}

.fc-list-event-title {

    color: white;

}

</style>

</x-app-layout>
