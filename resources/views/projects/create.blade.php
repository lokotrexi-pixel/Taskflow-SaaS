<x-app-layout>

<div class="max-w-4xl mx-auto py-10" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

    <div class="mb-8 animate-fade-in-up stagger-1">

        <h1 class="text-3xl font-bold text-white">
            ➕ Create Project
        </h1>

        <p class="text-gray-400 mt-2">
            Create a new project for your workspace.
        </p>

    </div>

    <form
        method="POST"
        action="{{ route('projects.store') }}"
        class="bg-[#111827]/80 border border-gray-700 rounded-2xl backdrop-blur-xl shadow-xl p-8 animate-fade-in-up stagger-2">

        @csrf

        <div class="mb-6">

            <label class="block text-gray-300 mb-2">
                Project Name
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">

        </div>

        <div class="mb-6">

            <label class="block text-gray-300 mb-2">
                Description
            </label>

            <textarea
                name="description"
                rows="5"
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">{{ old('description') }}</textarea>

        </div>

        <div class="mb-8">

            <label class="block text-gray-300 mb-2">
                Status
            </label>

            <select
                name="status"
                class="w-full bg-[#0F172A] border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-indigo-500 outline-none">

                <option value="active">
                    Active
                </option>

                <option value="archived">
                    Archived
                </option>

            </select>

        </div>

        <div class="flex flex-col sm:flex-row gap-3">

            <button
                type="submit"
                class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#5B5FEF] to-[#8B5CF6] text-white shadow-lg hover:scale-105 transition btn-press">

                🚀 Create Project

            </button>

            <a href="{{ route('projects.index') }}"
               class="px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white hover:bg-white/10 transition btn-press">

                Cancel

            </a>

        </div>

    </form>

</div>

</x-app-layout>
