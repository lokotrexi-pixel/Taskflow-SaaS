@php
    use Illuminate\Support\Facades\Auth;

    $navbarWorkspaces = \App\Models\Workspace::where('user_id', Auth::id())->get();
    $activeWorkspace = session('active_workspace_id');
@endphp

<x-layouts.app>

    @include('layouts.navbar')

    <main class="max-w-7xl mx-auto px-6 py-10">

        {{ $slot }}

    </main>

</x-layouts.app>