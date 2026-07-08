<x-app-layout>

    <div class="max-w-7xl mx-auto py-8">

        <div class="flex justify-between items-center mb-8">

            <div>

                <h1 class="text-3xl font-bold">
                    {{ $workspace->name }}
                </h1>

                <p class="text-gray-500 mt-2">
                    {{ $workspace->description ?? 'No description.' }}
                </p>

            </div>

            <a href="{{ route('projects.create') }}"
               class="bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700">

                + New Project

            </a>

        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="text-left px-6 py-4">
                            Project
                        </th>

                        <th class="text-left px-6 py-4">
                            Status
                        </th>

                        <th class="text-center px-6 py-4">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($workspace->projects as $project)

                    <tr class="border-t">

                        <td class="px-6 py-4">

                            {{ $project->name }}

                        </td>

                        <td class="px-6 py-4">

                            {{ ucfirst($project->status) }}

                        </td>

                        <td class="px-6 py-4 text-center">

                            <a
                                href="{{ route('projects.show',$project->id) }}"
                                class="text-indigo-600 font-semibold">

                                View

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3" class="text-center py-8 text-gray-500">

                            Belum ada Project.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>