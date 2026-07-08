<x-app-layout>

<div class="max-w-7xl mx-auto py-10">


    <!-- HEADER -->

    <div class="flex justify-between items-center mb-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Workspaces
        </h1>

        <p class="text-gray-500">
            Manage all your workspaces.
        </p>
    </div>


    <div class="flex gap-3">

        <a href="{{ route('dashboard') }}"
           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">

            ← Dashboard

        </a>


        <a href="{{ route('workspaces.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg">

            + New Workspace

        </a>

    </div>

</div>




    <!-- TABLE -->

    <div class="bg-white shadow rounded-xl overflow-hidden">


        <table class="w-full">


            <thead class="bg-gray-100">

                <tr>

                    <th class="text-left px-6 py-3">
                        Name
                    </th>


                    <th class="text-left px-6 py-3">
                        Description
                    </th>


                    <th class="text-left px-6 py-3">
                        Plan
                    </th>


                    <th class="text-left px-6 py-3">
                        Created
                    </th>


                    <th class="text-left px-6 py-3">
                        Action
                    </th>

                </tr>

            </thead>



            <tbody>


            @forelse($workspaces as $workspace)


                <tr class="border-t">


                    <td class="px-6 py-3 font-semibold">


                        {{ $workspace->name }}


                    </td>



                    <td class="px-6 py-3 text-gray-600">


                        {{ $workspace->description ?? '-' }}


                    </td>




                    <!-- PLAN STATUS -->

                    <td class="px-6 py-3">


                        @if($workspace->is_premium)

                            @if(auth()->user()->is_premium)

    <span class="px-3 py-1 rounded-full text-xs bg-indigo-100 text-indigo-700">

        ⭐ Premium

    </span>

@else

    <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">

        🔒 Locked

    </span>

@endif


                        @else


                            <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">

                                Basic

                            </span>


                        @endif


                    </td>





                    <td class="px-6 py-3 text-gray-500">


                        {{ $workspace->created_at->format('d M Y') }}


                    </td>




                    <td class="px-6 py-3">


                        @if($workspace->is_premium && !auth()->user()->is_premium)


                            <a href="{{ route('pricing.index') }}"
                               class="text-yellow-600 font-semibold">

                                🔒 Upgrade

                            </a>


                        @else



                            <div class="flex gap-3">


                                <a href="{{ route('workspaces.edit', $workspace->id) }}"
                                   class="text-blue-600">

                                    Edit

                                </a>



                                <form method="POST"
                                      action="{{ route('workspaces.destroy', $workspace->id) }}">

                                    @csrf

                                    @method('DELETE')


                                    <button class="text-red-600"
                                            onclick="return confirm('Delete workspace?')">

                                        Delete

                                    </button>


                                </form>


                            </div>


                        @endif


                    </td>



                </tr>



            @empty


                <tr>

                    <td colspan="5"
                        class="text-center py-10 text-gray-500">

                        No workspace found

                    </td>

                </tr>


            @endforelse



            </tbody>


        </table>


    </div>


</div>


</x-app-layout>