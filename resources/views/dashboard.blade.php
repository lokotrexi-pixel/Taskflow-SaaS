<x-app-layout>

<div class="max-w-7xl mx-auto py-10 px-6" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 50)">


    {{-- PREMIUM UNLOCK ANIMATION --}}
    @if($premiumAnimation)

<div 
    id="premium-alert"
    class="mb-8 bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] border border-indigo-400/30 backdrop-blur-xl text-white p-6 rounded-xl shadow-2xl animate-pulse transition-all duration-500 animate-fade-in-down">

    <h2 class="text-3xl font-bold">
        🎉 Premium Unlocked!
    </h2>

    <p class="mt-2 text-indigo-100">
        All Premium features are now available.
    </p>

</div>


<script>
    setTimeout(() => {

        const alert = document.getElementById('premium-alert');

        if(alert){

            alert.style.opacity = '0';

            setTimeout(() => {
                alert.remove();
            }, 500);

        }

    }, 2000);
</script>

@endif



    {{-- PREMIUM STATUS --}}
    @if($isPremium)

        <div class="mb-8 bg-[#0F172A]/80 border border-yellow-500/20 backdrop-blur-xl rounded-2xl p-6 shadow-2xl animate-fade-in-up stagger-1">

            <div class="flex items-center justify-between">

                <div>

                    <h2 class="text-xl font-bold text-yellow-400">
                        ⭐ Premium Plan Active
                    </h2>

                    <p class="text-gray-300 mt-1">
                        You have access to unlimited Workspaces, Projects, and Tasks.
                    </p>

                </div>


                <a href="{{ route('pricing.index') }}"
                   class="bg-gradient-to-r from-amber-400 to-orange-500 text-white px-6 py-3 rounded-xl shadow-lg hover:scale-105 transition-all duration-300 btn-press">

                    Manage Plan

                </a>

            </div>

        </div>

    @endif



    <!-- HEADER -->

    <!-- HEADER -->

<div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4 animate-fade-in-up stagger-2">

    <div>

        <h1 class="text-3xl font-bold text-white">
            SaaS Control Center
        </h1>

        <p class="text-gray-400 mt-1">
            Manage your Workspaces, Projects, and Tasks
        </p>

    </div>

    @if($isPremium)

        <a href="{{ route('export.workspace') }}"
           target="_blank"
          class="inline-flex items-center gap-2 bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] border border-indigo-400/30 backdrop-blur-xl text-white px-6 py-3 rounded-2xl shadow-2xl shadow-indigo-500/30 hover:scale-105 transition-all duration-300 btn-press">

            📄 Export Report

        </a>

    @else

        <a href="{{ route('pricing.index') }}"
           class="inline-flex items-center gap-2 bg-[#111827]/80 border border-gray-700 hover:border-indigo-500 text-white px-5 py-3 rounded-xl shadow-xl backdrop-blur-xl transition duration-300 btn-press">

            🔒 Export Report (Premium)

        </a>

    @endif

</div>



    <!-- NAV CARDS animate-fade-in-up stagger-3 -->

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">



        <!-- WORKSPACE -->

        <a href="{{ route('workspaces.index') }}"
           x-show="loaded"
           x-transition:enter="transition ease-out duration-[900ms]"
           x-transition:enter-start="opacity-0 translate-y-4"
           x-transition:enter-end="opacity-100 translate-y-0"
           x-transition:enter-delay="0ms"
           class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl p-6 rounded-xl shadow-xl hover:border-indigo-500 hover:shadow-indigo-500/20 hover:-translate-y-1 transition-all duration-300 btn-press animate-fade-in-up stagger-1">

            <h2 class="text-xl font-bold text-white">
                Workspaces
            </h2>

            <p class="text-gray-400 mt-2">
                Manage your workspaces
            </p>

        </a>




        <!-- PROJECT -->

        <a href="{{ route('projects.index') }}"
           x-show="loaded"
           x-transition:enter="transition ease-out duration-[900ms]"
           x-transition:enter-start="opacity-0 translate-y-4"
           x-transition:enter-end="opacity-100 translate-y-0"
           x-transition:enter-delay="120ms"
           class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl p-6 rounded-xl shadow-xl hover:border-indigo-500 hover:shadow-indigo-500/20 hover:-translate-y-1 transition-all duration-300 btn-press animate-fade-in-up stagger-2">


            <h2 class="text-xl font-bold text-white">
                Projects
            </h2>

            <p class="text-gray-400 mt-2">
                Organize your projects
            </p>


        </a>





        <!-- TASK -->

        <a href="{{ route('tasks.index') }}"
           x-show="loaded"
           x-transition:enter="transition ease-out duration-[900ms]"
           x-transition:enter-start="opacity-0 translate-y-4"
           x-transition:enter-end="opacity-100 translate-y-0"
           x-transition:enter-delay="240ms"
           class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl p-6 rounded-xl shadow-xl hover:border-indigo-500 hover:shadow-indigo-500/20 hover:-translate-y-1 transition-all duration-300 btn-press animate-fade-in-up stagger-3">

            <h2 class="text-xl font-bold text-white">
                Tasks
            </h2>

            <p class="text-gray-400 mt-2">
                Track your tasks
            </p>


        </a>



<!-- CALENDAR -->

@if($isPremium)

<a href="{{ route('calendar.index') }}"
   x-show="loaded"
   x-transition:enter="transition ease-out duration-[900ms]"
   x-transition:enter-start="opacity-0 translate-y-4"
   x-transition:enter-end="opacity-100 translate-y-0"
   x-transition:enter-delay="360ms"
   class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl p-6 rounded-xl shadow-xl hover:border-indigo-500 hover:shadow-indigo-500/20 hover:-translate-y-1 transition-all duration-300 btn-press animate-fade-in-up stagger-4">

    <h2 class="text-xl font-bold text-white">
        📅 Calendar
    </h2>

    <p class="text-gray-400 mt-2">
        View deadlines in calendar mode
    </p>

</a>

@else

<a href="{{ route('pricing.index') }}"
   x-show="loaded"
   x-transition:enter="transition ease-out duration-[900ms]"
   x-transition:enter-start="opacity-0 translate-y-4"
   x-transition:enter-end="opacity-100 translate-y-0"
   x-transition:enter-delay="480ms"
   class="bg-[#111827]/70 border-2 border-dashed border-gray-600 backdrop-blur-xl p-6 rounded-xl hover:border-indigo-500 transition-all duration-300 btn-press animate-fade-in-up stagger-5">

    <h2 class="text-xl font-bold text-gray-300">
        🔒 Calendar
    </h2>

    <p class="text-gray-500 mt-2">
        Premium Feature
    </p>

</a>

@endif

        <!-- PREMIUM -->

        <a href="{{ route('pricing.index') }}"
           x-show="loaded"
           x-transition:enter="transition ease-out duration-[900ms]"
           x-transition:enter-start="opacity-0 translate-y-4"
           x-transition:enter-end="opacity-100 translate-y-0"
           x-transition:enter-delay="480ms"
           class="bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] border border-indigo-400/30 backdrop-blur-xl text-white p-6 rounded-xl shadow-2xl shadow-indigo-500/30 hover:scale-[1.02] transition-all duration-300 btn-press animate-fade-in-up stagger-5">


            <h2 class="text-xl font-bold">

                @if($isPremium)

                    ⭐ Premium Active

                @else

                    Premium

                @endif

            </h2>


            <p class="mt-2 text-indigo-100">

                @if($isPremium)

                    Unlimited features unlocked

                @else

                    Unlock unlimited Workspaces, Projects and Tasks

                @endif

            </p>


        </a>



    </div>





    <!-- QUICK STATS -->
     @if($isPremium)

<div x-show="loaded"
     x-transition:enter="transition ease-out duration-700"
     x-transition:enter-start="opacity-0 translate-y-6"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:enter-delay="350ms"
     class="mt-8 bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-xl shadow-xl p-6">
    <h2 class="text-lg font-bold text-white mb-5">
        📊 Advanced Analytics
    </h2>

    <div class="h-80">
        <canvas id="taskChart"></canvas>
    </div>

</div>

@else

<div x-show="loaded"
     x-transition:enter="transition ease-out duration-700"
     x-transition:enter-start="opacity-0 translate-y-6"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:enter-delay="400ms"
     class="mt-8 bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-xl shadow-xl p-6 text-center">

    <h2 class="text-lg font-bold text-white">
        📊 Advanced Analytics
    </h2>

    <p class="text-gray-400 mt-3">
        Upgrade to Premium to unlock analytics.
    </p>

    <a href="{{ route('pricing.index') }}"
       class="inline-block mt-5 bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] px-5 py-2 rounded-lg text-white shadow-lg hover:scale-105 transition">

        Upgrade Now

    </a>

</div>

@endif

    <div x-show="loaded"
         x-transition:enter="transition ease-out duration-700"
         x-transition:enter-start="opacity-0 translate-y-6"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:enter-delay="450ms"
         class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-xl shadow-xl p-6">


        <h2 class="font-bold text-lg text-white mb-4">
            Quick Overview
        </h2>



        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">


            <div>

                <p class="text-gray-400">
                    Workspace
                </p>

                <p class="text-2xl font-bold text-white">
                    {{ $totalWorkspace }}
                </p>

            </div>



            <div>

                <p class="text-gray-400">
                    Projects
                </p>

                <p class="text-2xl font-bold text-white">
                    {{ $totalProject }}
                </p>

            </div>




            <div>

                <p class="text-gray-400">
                    Tasks
                </p>

                <p class="text-2xl font-bold text-white">
                    {{ $totalTask }}
                </p>

            </div>





            <div>

                <p class="text-gray-400">
                    Done
                </p>

                <p class="text-2xl font-bold text-green-600">
                    {{ $doneTask }}
                </p>

            </div>



        </div>


    </div>


</div>

@if($isPremium)

<div x-show="loaded"
     x-transition:enter="transition ease-out duration-700"
     x-transition:enter-start="opacity-0 translate-y-6"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:enter-delay="500ms"
     class="mt-8 bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-xl shadow-xl p-6">

    <h2 class="text-lg font-bold text-white mb-5">
        🕒 Recent Activity
    </h2>

    @forelse($activities as $activity)

        <div class="flex items-center justify-between border-b py-3 last:border-0">

            <div>

                @if($activity['type'] == 'project')

                    <p class="font-medium text-gray-200">
                        📁 Project
                        <span class="font-bold">{{ $activity['title'] }}</span>
                        created
                    </p>

                @else

                    <p class="font-medium text-gray-200">
                        ✅ Task
                        <span class="font-bold">{{ $activity['title'] }}</span>
                        created
                    </p>

                @endif

            </div>

            <span class="text-sm text-gray-400">
                {{ $activity['time']->diffForHumans() }}
            </span>

        </div>

    @empty

        <p class="text-gray-400">
            No recent activity.
        </p>

    @endforelse

</div>

@else

<div x-show="loaded"
     x-transition:enter="transition ease-out duration-700"
     x-transition:enter-start="opacity-0 translate-y-6"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:enter-delay="500ms"
     class="mt-8 bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-xl shadow-xl p-6 text-center">

    <h2 class="text-lg font-bold text-white">
        🕒 Activity Timeline
    </h2>

    <p class="text-gray-400 mt-3">
        Upgrade to Premium to unlock Activity Timeline.
    </p>

    <a href="{{ route('pricing.index') }}"
       class="inline-block mt-5 bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white px-5 py-2 rounded-lg shadow-lg hover:scale-105 transition">

        Upgrade Now

    </a>

</div>

@endif

@if($isPremium)

<script>

document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById('taskChart');

    if (!ctx) return;

    const taskData = @json([
        $todoTask,
        $doingTask,
        $doneTask
    ]);

    new Chart(ctx, {

        type: 'doughnut',

        data: {
            labels: ['Todo', 'Doing', 'Done'],
            datasets: [{
                data: taskData,
                backgroundColor: [
                    '#f59e0b',
                    '#3b82f6',
                    '#10b981'
                ],
                borderWidth: 0
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }

    });

});

</script>

@endif

</x-app-layout>