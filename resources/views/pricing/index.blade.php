<x-app-layout>

@if(session('error'))
    <div class="max-w-6xl mx-auto mt-6 animate-fade-in-down">
        <div class="bg-red-500/10 border border-red-500/30 text-red-300 backdrop-blur-xl px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    </div>
@endif


@if(session('success'))
    <div class="max-w-6xl mx-auto mt-6 animate-fade-in-down">
        <div class="bg-green-500/10 border border-green-500/30 text-green-300 backdrop-blur-xl px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    </div>
@endif


<div class="max-w-7xl mx-auto py-10 px-6" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

    <h1 class="text-4xl font-bold text-white mb-2 animate-fade-in-up stagger-1">
        Pricing
    </h1>

    <p class="text-gray-400 mb-8 animate-fade-in-up stagger-2">
        Choose the plan that fits your needs.
    </p>


    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">


        <!-- BASIC -->

        <div class="bg-[#111827]/80 border border-gray-700 backdrop-blur-xl rounded-2xl shadow-xl p-8 flex flex-col transition-all duration-300 animate-fade-in-up stagger-3">

            <h2 class="text-2xl font-bold text-white">
                Basic
            </h2>

            <p class="text-gray-400 mb-6">
                Free
            </p>


            <ul class="space-y-3 text-gray-300">

                <li>✅ 1 Workspace</li>

                <li>✅ 2 Projects</li>

                <li>✅ 5 Tasks</li>

                 <li>✅ Workspace Management</li>

    <li>✅ Project &amp; Task Management</li>

               

            </ul>


 <div class="mt-12"></div>
            @if(auth()->user()->is_premium)

                <form method="POST" action="{{ route('pricing.basic') }}">
                    @csrf

                    <button
                        type="submit"
                        class="mt-8 mb-2 w-full bg-[#1E293B] text-gray-300 font-semibold py-3 rounded-xl border border-gray-700 hover:border-indigo-500 hover:bg-[#273449] transition btn-press">

                        Back to Basic

                    </button>

                </form>

            @else

                <button
                    class="mt-8 w-full bg-[#1E293B] text-gray-300 py-3 rounded-lg border border-gray-700 cursor-default">

                    Current Plan

                </button>

            @endif


        </div>



        <!-- PREMIUM -->

        <div class="relative bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6]
                    border border-indigo-400/30
                    backdrop-blur-xl
                    rounded-2xl
                    shadow-2xl
                    shadow-indigo-500/30
                    p-8
                    flex flex-col animate-fade-in-up stagger-4">

            <span class="absolute top-5 right-5 bg-yellow-300 text-black px-4 py-1 rounded-full text-sm font-bold">
                MOST POPULAR
            </span>

            <h2 class="text-2xl font-bold text-white">
                Premium
            </h2>


            <p class="mb-6 text-indigo-100">
                Rp49.000 / month
            </p>



            <ul class="space-y-3 text-white">

                <li>🚀 Unlimited Workspaces</li>

                <li>🚀 Unlimited Projects</li>

                <li>🚀 Unlimited Tasks</li>

                <li>📊 Advanced Analytics</li>

                <li>🕒 Activity Timeline</li>

                <li>🔍 Advanced Search & Filter</li>

                <li>📅 Calendar View</li>

                <li>📄 Export PDF</li>

            </ul>



            @if(auth()->user()->is_premium)

                <button
                    class="mt-8 mb-2 w-full bg-white text-[#5B5FEF] font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition">

                    Premium Active 🎉

                </button>

            @else


                <form method="POST" action="{{ route('pricing.upgrade') }}">

                    @csrf

                <button
                    type="submit"
                    class="mt-8 w-full bg-white text-indigo-700 font-semibold py-3 rounded-lg shadow-lg hover:bg-gray-100 hover:scale-[1.02] transition-all duration-300 btn-press">

                        Upgrade Now

                    </button>

                </form>


            @endif



            <p class="text-sm mt-6 text-center text-indigo-100/80">
                Demo Version - Payment Gateway Coming Soon
            </p>


        </div>


    </div>


</div>


</x-app-layout>
