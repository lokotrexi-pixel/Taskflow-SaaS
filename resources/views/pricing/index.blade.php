<x-app-layout>

@if(session('error'))
    <div class="max-w-6xl mx-auto mt-6">
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    </div>
@endif


@if(session('success'))
    <div class="max-w-6xl mx-auto mt-6">
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    </div>
@endif


<div class="max-w-7xl mx-auto">

    <h1 class="text-3xl font-bold mb-2">
        Pricing
    </h1>

    <p class="text-gray-500 mb-8">
        Choose the plan that fits your needs.
    </p>


    <div class="grid md:grid-cols-2 gap-8">


        <!-- BASIC -->

        <div class="bg-white rounded-xl shadow p-8 border">

            <h2 class="text-2xl font-bold">
                Basic
            </h2>

            <p class="text-gray-500 mb-6">
                Free
            </p>


            <ul class="space-y-3">

                <li>✅ 1 Workspace</li>

                <li>✅ 2 Projects</li>

                <li>✅ 5 Tasks</li>

                <li>✅ Dashboard</li>

                <li>✅ Search</li>

                <li>✅ Workspace Switching</li>

            </ul>


            @if(auth()->user()->is_premium)

                <form method="POST" action="{{ route('pricing.basic') }}">
                    @csrf

                    <button
                        class="mt-8 w-full bg-gray-200 text-gray-700 font-semibold py-3 rounded-lg hover:bg-gray-300">

                        Back to Basic

                    </button>

                </form>

            @else

                <button
                    class="mt-8 w-full bg-gray-300 text-gray-700 py-3 rounded-lg cursor-default">

                    Current Plan

                </button>

            @endif


        </div>



        <!-- PREMIUM -->

        <div class="bg-indigo-600 text-white rounded-xl shadow-lg p-8">


            <h2 class="text-2xl font-bold">
                Premium
            </h2>


            <p class="mb-6">
                Rp49.000 / month
            </p>



            <ul class="space-y-3">

                <li>🚀 Unlimited Workspace</li>

                <li>🚀 Unlimited Project</li>

                <li>🚀 Unlimited Task</li>

                <li>📊 Dashboard Analytics</li>

                <li>📄 Export PDF</li>

                <li>🎨 Custom Theme</li>

                <li>💬 Priority Support</li>

            </ul>



            @if(auth()->user()->is_premium)

                <button
                    class="mt-8 w-full bg-white text-indigo-700 font-semibold py-3 rounded-lg cursor-default">

                    Premium Active 🎉

                </button>

            @else


                <form method="POST" action="{{ route('pricing.upgrade') }}">

                    @csrf

                    <button
                        type="submit"
                        class="mt-8 w-full bg-white text-indigo-700 font-semibold py-3 rounded-lg hover:bg-gray-100">

                        Upgrade Now

                    </button>

                </form>


            @endif



            <p class="text-xs mt-4 text-indigo-100">
                Demo Version - Payment Gateway Coming Soon
            </p>


        </div>


    </div>


</div>


</x-app-layout>