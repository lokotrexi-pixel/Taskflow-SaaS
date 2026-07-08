<x-app-layout>

<div class="max-w-7xl mx-auto py-10">


    {{-- PREMIUM UNLOCK ANIMATION --}}
    @if($premiumAnimation)

<div 
    id="premium-alert"
    class="mb-8 bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-6 rounded-xl shadow-lg animate-pulse transition-opacity duration-500">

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

        <div class="mb-8 bg-yellow-50 border border-yellow-300 rounded-xl p-5">

            <div class="flex items-center justify-between">

                <div>

                    <h2 class="text-xl font-bold text-yellow-700">
                        ⭐ Premium Plan Active
                    </h2>

                    <p class="text-yellow-600 mt-1">
                        You have access to unlimited Workspaces, Projects, and Tasks.
                    </p>

                </div>


                <a href="{{ route('pricing.index') }}"
                   class="bg-yellow-500 text-white px-5 py-2 rounded-lg hover:bg-yellow-600">

                    Manage Plan

                </a>

            </div>

        </div>

    @endif




    <!-- HEADER -->

    <div class="mb-10">

        <h1 class="text-3xl font-bold text-gray-800">
            SaaS Control Center
        </h1>

        <p class="text-gray-500 mt-1">
            Manage your Workspaces, Projects, and Tasks
        </p>

    </div>




    <!-- NAV CARDS -->

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">



        <!-- WORKSPACE -->

        <a href="{{ route('workspaces.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">

            <h2 class="text-xl font-bold text-gray-800">
                Workspaces
            </h2>

            <p class="text-gray-500 mt-2">
                Manage your workspaces
            </p>

        </a>




        <!-- PROJECT -->

        <a href="{{ route('projects.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">


            <h2 class="text-xl font-bold text-gray-800">
                Projects
            </h2>

            <p class="text-gray-500 mt-2">
                Organize your projects
            </p>


        </a>





        <!-- TASK -->

        <a href="{{ route('tasks.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">


            <h2 class="text-xl font-bold text-gray-800">
                Tasks
            </h2>

            <p class="text-gray-500 mt-2">
                Track your tasks
            </p>


        </a>






        <!-- PREMIUM -->

        <a href="{{ route('pricing.index') }}"
           class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-6 rounded-xl shadow hover:shadow-xl transition">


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

    <div class="bg-white rounded-xl shadow p-6">


        <h2 class="font-bold text-lg mb-4">
            Quick Overview
        </h2>



        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">


            <div>

                <p class="text-gray-500">
                    Workspace
                </p>

                <p class="text-2xl font-bold">
                    {{ $totalWorkspace }}
                </p>

            </div>



            <div>

                <p class="text-gray-500">
                    Projects
                </p>

                <p class="text-2xl font-bold">
                    {{ $totalProject }}
                </p>

            </div>




            <div>

                <p class="text-gray-500">
                    Tasks
                </p>

                <p class="text-2xl font-bold">
                    {{ $totalTask }}
                </p>

            </div>





            <div>

                <p class="text-gray-500">
                    Done
                </p>

                <p class="text-2xl font-bold text-green-600">
                    {{ $doneTask }}
                </p>

            </div>



        </div>


    </div>


</div>


</x-app-layout>