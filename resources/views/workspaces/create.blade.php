<x-app-layout>

    <div class="max-w-3xl mx-auto py-8">

        <div class="mb-8">

            <h1 class="text-3xl font-bold text-gray-800">
                Create Workspace
            </h1>

            <p class="text-gray-500 mt-2">
                Create a new workspace to organize your projects.
            </p>

        </div>

        @if ($errors->any())

            <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4">

                <ul class="list-disc list-inside text-red-600">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <div class="bg-white rounded-2xl shadow p-8">

            <form method="POST"
                  action="{{ route('workspaces.store') }}">

                @csrf

                <div class="mb-6">

                    <label class="block font-semibold mb-2">

                        Workspace Name

                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Example: College Project"
                        required>

                </div>

                <div class="mb-8">

                    <label class="block font-semibold mb-2">

                        Description

                    </label>

                    <textarea
                        name="description"
                        rows="4"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Write a short description...">{{ old('description') }}</textarea>

                </div>

                <div class="flex justify-end gap-3">

                    <a href="{{ route('workspaces.index') }}"
                       class="px-6 py-3 rounded-xl border border-gray-300 hover:bg-gray-100">

                        Cancel

                    </a>

                    <button
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                        Create Workspace

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>