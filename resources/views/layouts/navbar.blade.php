<nav class="sticky top-0 z-50">

    <div class="backdrop-blur-2xl bg-white/5 border-b border-white/10">

        <div class="max-w-7xl mx-auto h-20 px-8 flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('dashboard') }}"
               class="flex flex-col leading-tight">

                <span class="text-2xl font-extrabold tracking-wide text-white">
                    Task<span class="text-indigo-400">Flow</span>
                </span>

                <span class="text-xs text-gray-400">
                    Project Management SaaS
                </span>

            </a>


            <div class="flex items-center gap-5">


        {{-- Workspace Dropdown SaaS --}}
<div x-data="{ open:false }" class="relative">

    <button
    type="button"
    @click="open = !open"
        class="flex items-center gap-3 px-5 py-3 rounded-xl
               bg-white/5 border border-white/10
               hover:bg-white/10 transition">

        <div class="w-9 h-9 rounded-lg bg-indigo-500/20 
                    flex items-center justify-center">

            <span class="text-indigo-400 text-lg">
                ▣
            </span>

        </div>


        <div class="text-left">

            @php
                $currentWorkspace = $navbarWorkspaces
                    ->where('id', $activeWorkspace)
                    ->first();
            @endphp


            <p class="text-white font-semibold text-sm">
                {{ $currentWorkspace?->name ?? 'Workspace' }}
            </p>


            <p class="text-xs text-gray-400">
                Workspace
            </p>

        </div>


        <svg class="w-4 h-4 text-gray-400"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"/>

        </svg>


    </button>



    {{-- Dropdown Menu --}}
    <div
        x-show="open"
        @click.outside="open=false"
        x-transition
        class="absolute right-0 mt-3 w-72
               rounded-2xl
               bg-slate-900
               border border-white/10
               shadow-2xl
               overflow-hidden">


        @foreach($navbarWorkspaces as $workspace)

            @php
    $premium = $workspace->is_premium;
@endphp


            <form action="{{ route('workspace.switch') }}"
                  method="POST">

                @csrf

                <input type="hidden"
                       name="workspace_id"
                       value="{{ $workspace->id }}">


                <button
                type="submit"

                class="w-full flex items-center justify-between px-5 py-4 hover:bg-white/5 transition">


                    <div class="flex items-center gap-3">


                        <div class="w-10 h-10 rounded-xl
                                    {{ $premium 
                                    ? 'bg-indigo-500/20' 
                                    : 'bg-gray-500/20' }}
                                    flex items-center justify-center">

                            <span>
                                {{ $premium ? '🚀' : '▣' }}
                            </span>

                        </div>


                        <div class="text-left">

                            <p class="text-white font-medium">
                                {{ $workspace->name }}
                            </p>


                            <p class="text-xs text-gray-400">

                                {{ $premium 
                                    ? 'Premium Workspace'
                                    : 'Free Workspace'
                                }}

                            </p>

                        </div>


                    </div>



                    @if($premium)

                        <span
                            class="px-2 py-1 text-xs rounded-full
                                   bg-indigo-500/20
                                   text-indigo-300">

                            PRO

                        </span>

                    @else

                        <span
                            class="px-2 py-1 text-xs rounded-full
                                   bg-gray-500/20
                                   text-gray-300">

                            BASIC

                        </span>

                    @endif


                </button>


            </form>


        @endforeach


    </div>

</div>

                {{-- User --}}
                <div class="text-right">

                    <p class="font-semibold text-white">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs text-gray-400">
                        {{ Auth::user()->email }}
                    </p>

                </div>


                {{-- Profile --}}
                <a href="{{ route('profile.edit') }}"
                   class="px-4 py-2 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition text-white">

                    Profile

                </a>


                {{-- Logout --}}
                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button
                        class="px-5 py-2 rounded-xl bg-gradient-to-r from-red-500 to-rose-600 hover:scale-105 transition text-white">

                        Logout

                    </button>

                </form>


            </div>

        </div>

    </div>

</nav>