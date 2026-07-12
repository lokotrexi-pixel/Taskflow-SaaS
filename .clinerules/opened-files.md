# Opened Files
## File Name
app\View\Components\AppLayout.php
## File Content
<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}

# Opened Files
## File Name
resources\views\layouts\app.blade.php
## File Content
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'TaskFlow') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @php
        use Illuminate\Support\Facades\Auth;

        $navbarWorkspaces = Auth::check()
            ? \App\Models\Workspace::where('user_id', Auth::id())->get()
            : collect();

        $activeWorkspace = session('active_workspace_id');
    @endphp

</head>

<body class="font-[Inter] bg-[#09090F] text-white antialiased">


<div class="min-h-screen relative overflow-hidden">

    {{-- Background --}}
    <div
        class="absolute inset-0
        bg-[linear-gradient(rgba(255,255,255,0.05)_1px,transparent_1px),
        linear-gradient(90deg,rgba(255,255,255,0.05)_1px,transparent_1px)]
        bg-[size:60px_60px] opacity-40">
    </div>

    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-indigo-600/20 blur-[150px] rounded-full"></div>

    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-fuchsia-600/20 blur-[180px] rounded-full"></div>

    <div class="relative z-10">

        @auth

            @include('layouts.navbar')

        @endauth

        <main class="max-w-7xl mx-auto px-6 py-10">

            {{ $slot }}

        </main>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

    if (!document.startViewTransition) return;

    document.querySelectorAll('a').forEach(link => {

        const url = new URL(link.href);

        if (
            url.origin === window.location.origin &&
            !link.href.includes('#')
        ) {

            link.addEventListener('click', e => {

                e.preventDefault();

                document.startViewTransition(() => {
                    window.location.href = link.href;
                });

            });

        }

    });

});
</script>
</body>

</html>
# Opened Files
## File Name
resources\views\components\dropdown.blade.php
## File Content
@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-white'])

@php
$alignmentClasses = match ($align) {
    'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
    'top' => 'origin-top',
    default => 'ltr:origin-top-right rtl:origin-top-left end-0',
};

$width = match ($width) {
    '48' => 'w-48',
    default => $width,
};
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }}"
            style="display: none;"
            @click="open = false">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>

# Opened Files
## File Name
resources\views\components\app-layout.blade.php
## File Content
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
# Opened Files
## File Name
database\factories\UserFactory.php
## File Content
<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}

