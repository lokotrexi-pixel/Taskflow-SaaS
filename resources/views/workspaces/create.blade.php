<x-app-layout>

<div class="max-w-4xl mx-auto py-10" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

    <div class="mb-8 animate-fade-in-up stagger-1">

        <h1 class="text-3xl font-bold text-white">
            ➕ Create Workspace
        </h1>

        <p class="text-gray-400 mt-2">
            Create a workspace to organize your projects.
        </p>

    </div>

    @if ($errors->any())

        <div class="mb-6 rounded-2xl border border-red-500/30 bg-red-500/10 p-5 animate-fade-in-down">

            <ul class="list-disc list-inside text-red-300">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form
        method="POST"
        action="{{ route('workspaces.store') }}"
        class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl shadow-xl p-8 animate-fade-in-up stagger-2">

        @csrf

        <div class="mb-6">

            <label class="block text-gray-300 mb-2">

                Workspace Name

            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                placeholder="Example : UAS Project"
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">

        </div>

        <div class="mb-8">

            <label class="block text-gray-300 mb-2">

                Description

            </label>

            <textarea
                name="description"
                rows="5"
                placeholder="Write workspace description..."
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">{{ old('description') }}</textarea>

        </div>

        <div class="flex flex-col sm:flex-row gap-3">

            <button
                type="submit"
                class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white shadow-lg hover:scale-105 transition btn-press">

                🚀 Create Workspace

            </button>

            <a href="{{ route('workspaces.index') }}"
               class="px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition btn-press">

                Cancel

            </a>

        </div>

    </form>

</div>

</x-app-layout>
