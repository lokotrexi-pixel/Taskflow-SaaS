<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TaskFlow | Modern Project Management</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])

</head>

<body class="bg-[#09090B] text-slate-100 scroll-smooth">

<!-- ================= NAVBAR ================= -->

<nav class="navbar-glass fixed top-0 left-0 w-full z-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="h-20 flex items-center justify-between">

            <a href="/" class="text-3xl font-extrabold gradient-text">
                TaskFlow
            </a>

            <div class="hidden lg:flex items-center gap-8 font-medium">

                <a href="#features" class="text-slate-300 hover:text-white transition">
                    Features
                </a>

                <a href="#workflow" class="text-slate-300 hover:text-white transition">
                    Workflow
                </a>

                <a href="#pricing" class="text-slate-300 hover:text-white transition">
                    Pricing
                </a>

                <a href="#about" class="text-slate-300 hover:text-white transition">
                    About
                </a>

                <a href="{{ route('login') }}"
                       class="text-slate-300 hover:text-white transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="btn-primary">

                    Get Started

                </a>

            </div>

        </div>

    </div>

</nav>

<!-- ================= HERO ================= -->

<section class="pt-40 pb-32 overflow-hidden relative">
    <div class="blur-circle bg-blue-500 top-0 left-0"></div>

<div class="blur-circle bg-indigo-500 bottom-0 right-0"></div>

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-20 items-center">

            <!-- LEFT -->

            <div>

                <span
class="glass inline-flex items-center gap-2 px-5 py-2 rounded-full text-blue-300 font-semibold">

                    🚀 Modern SaaS Project Management

                </span>

                <h1 class="hero-title text-6xl lg:text-7xl font-extrabold leading-tight">

                    Organize your

                    <span
                         class="gradient-text">

                        Workspace,

                    </span>

                    Projects & Tasks

                    beautifully.

                </h1>

                <p class="hero-text mt-8 text-xl leading-9 text-slate-400">

                    TaskFlow helps students, freelancers and teams
                    manage projects, deadlines and daily work with
                    a modern, fast and intuitive SaaS experience.

                </p>

                <div class="flex gap-5 mt-12">

                    <a href="{{ route('register') }}"
class="btn-primary">

                        Get Started

                    </a>

                    <a href="#pricing"
class="btn-secondary">

                        View Pricing

                    </a>

                </div>

            </div>

            <!-- RIGHT -->
<div class="hidden lg:block">

    <div class="hero-image hero-dashboard">

        <div class="relative w-full h-full">

            {{-- Dashboard Mockup --}}
            <div class="absolute inset-0 flex items-center justify-center">

                <div class="w-full max-w-md bg-[#111827]/90 border border-gray-700 rounded-2xl shadow-2xl p-6 space-y-4">

                    {{-- Header --}}
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-lg font-bold text-white">Dashboard</div>
                            <div class="text-xs text-gray-400">Welcome back, User</div>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 text-sm">👤</div>
                    </div>

                    {{-- Stats --}}
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-white/5 rounded-xl p-3 text-center">
                            <div class="text-xs text-gray-400">Workspace</div>
                            <div class="text-xl font-bold text-white">3</div>
                        </div>
                        <div class="bg-white/5 rounded-xl p-3 text-center">
                            <div class="text-xs text-gray-400">Projects</div>
                            <div class="text-xl font-bold text-white">12</div>
                        </div>
                        <div class="bg-white/5 rounded-xl p-3 text-center">
                            <div class="text-xs text-gray-400">Tasks</div>
                            <div class="text-xl font-bold text-white">48</div>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="bg-white/5 rounded-xl p-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-300">Progress</span>
                            <span class="text-indigo-400 font-semibold">75%</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-gradient-to-r from-indigo-500 to-blue-500 h-2 rounded-full" style="width: 75%"></div>
                        </div>
                    </div>

                    {{-- Task List --}}
                    <div class="space-y-2">
                        <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3">
                            <div class="w-2 h-2 rounded-full bg-green-400"></div>
                            <span class="text-sm text-gray-300 flex-1">Design System</span>
                            <span class="text-xs text-green-400">Done</span>
                        </div>
                        <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3">
                            <div class="w-2 h-2 rounded-full bg-blue-400"></div>
                            <span class="text-sm text-gray-300 flex-1">API Integration</span>
                            <span class="text-xs text-blue-400">Doing</span>
                        </div>
                        <div class="flex items-center gap-3 bg-white/5 rounded-xl p-3">
                            <div class="w-2 h-2 rounded-full bg-yellow-400"></div>
                            <span class="text-sm text-gray-300 flex-1">Documentation</span>
                            <span class="text-xs text-yellow-400">Todo</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



</section>
<!-- ================= FEATURES ================= -->

<section id="features" class="py-32">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-20">

            <span class="text-blue-600 font-bold uppercase tracking-[0.25em] text-sm">

                Features

            </span>

            <h2 class="section-title mt-5">

                Everything you need to stay productive

            </h2>

            <p class="section-subtitle text-xl mt-6 max-w-3xl mx-auto leading-9">

                Organize your academic, freelance and personal work
                with a clean and modern workspace.

            </p>

        </div>

        <div class="grid lg:grid-cols-3 gap-8">

            <!-- Workspace -->

            <div class="glass-card card-hover reveal p-10">

                <div class="glass w-20 h-20 rounded-3xl flex items-center justify-center text-5xl">

    📁

</div>

                <h3 class="text-3xl font-bold mt-8">

                    Workspace

                </h3>

                <p class="text-slate-300 leading-8 mt-5">

                    Separate your activities into different workspaces
                    such as College, Freelance, Personal or Organization.

                </p>

            </div>

            <!-- Project -->

            <div class="glass-card card-hover reveal p-10">

                <div class="glass w-20 h-20 rounded-3xl flex items-center justify-center text-5xl">

    📂

</div>

                <h3 class="text-3xl font-bold mt-8">

                    Project

                </h3>

                <p class="text-slate-300 leading-8 mt-5">

                    Every workspace contains multiple projects with
                    Active and Archived status management.

                </p>

            </div>

<!-- Task -->

<div class="glass-card card-hover reveal p-10">

    <div class="glass w-20 h-20 rounded-3xl flex items-center justify-center text-5xl">

        ✅

    </div>

    <h3 class="text-3xl font-bold mt-8">

        Task

    </h3>

    <p class="text-slate-300 leading-8 mt-5">

        Track every task with deadlines,
        Todo, Doing and Done status.

    </p>

</div>

        </div>

    </div>

</section>

<!-- ================= WORKFLOW ================= -->

<section id="workflow" class="py-32">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-20">

            <span class="text-blue-600 font-bold uppercase tracking-[0.25em] text-sm">

                Workflow

            </span>

            <h2 class="section-title mt-5">

                How TaskFlow Works

            </h2>

            <p class="section-subtitle mt-5">

                Complete your work in three simple steps.

            </p>

        </div>

        <div class="relative grid lg:grid-cols-3 gap-10">

           <div class="hidden lg:block absolute top-14 left-1/2 -translate-x-1/2 w-3/4 h-1 bg-white/10"></div>

            <!-- STEP 1 -->

            <div class="glass-card reveal p-10 text-center">

                <div class="mx-auto w-24 h-24 rounded-full bg-blue-600 text-white flex items-center justify-center text-4xl font-bold shadow-xl">

                    1

                </div>

                <h3 class="text-3xl font-bold mt-8">

                    Create Workspace

                </h3>

                <p class="text-slate-300 mt-6 leading-8">

                    Example:

                    <br>

                    <strong>College Semester 6</strong>

                </p>

            </div>

            <!-- STEP 2 -->

            <div class="glass-card reveal p-10 text-center">

                <div class="mx-auto w-24 h-24 rounded-full bg-blue-600 text-white flex items-center justify-center text-4xl font-bold shadow-xl">

                    2

                </div>

                <h3 class="text-3xl font-bold mt-8">

                    Add Projects

                </h3>

                <p class="text-slate-300 mt-6 leading-8">

                    Example:

                    <br>

                    <strong>Final Web Programming</strong>

                </p>

            </div>

            <!-- STEP 3 -->

            <div class="glass-card reveal p-10 text-center">

                <div class="mx-auto w-24 h-24 rounded-full bg-blue-600 text-white flex items-center justify-center text-4xl font-bold shadow-xl">

                    3

                </div>

                <h3 class="text-3xl font-bold mt-8">

                    Complete Tasks

                </h3>

                <p class="text-slate-300 mt-6 leading-8">

                    Example:

                    <br>

                    <strong>Presentation</strong>

                </p>

            </div>

        </div>

    </div>

</section>
<!-- ================= PRICING ================= -->

<section id="pricing" class="py-32">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-20">

            <span class="text-blue-600 font-bold uppercase tracking-[0.25em] text-sm">
                Pricing
            </span>

            <h2 class="section-title mt-5">
                Choose Your Plan
            </h2>

            <p class="section-subtitle mt-5">
                Start free today and upgrade anytime.
            </p>

        </div>

        <div class="grid lg:grid-cols-2 gap-10 max-w-5xl mx-auto">

            <!-- BASIC -->

            <div class="glass-card reveal p-10">

                <h3 class="text-3xl font-bold">
                    Basic
                </h3>

                <p class="text-slate-300 mt-3">

    Perfect for students and personal projects.

</p>

                <div class="mt-8">

                    <span class="text-6xl font-black">
                        Free
                    </span>

                </div>

                <ul class="space-y-5 mt-10 text-lg">

                    <li>✅ 1 Workspace</li>

                    <li>✅ 2 Projects</li>

                    <li>✅ 5 Tasks</li>

                    <li>✅ Workspace Management</li>

                    <li>✅ Project &amp; Task Management</li>

                    <li>✅ Dashboard Overview</li>

                </ul>

                <a href="{{ route('register') }}"
                   class="btn-primary w-full mt-10">

                    Get Started

                </a>

            </div>

            <!-- PREMIUM -->

            <div class="reveal rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-2xl p-10 relative hover:scale-105 transition duration-300">

                <span class="absolute top-5 right-5 bg-yellow-300 text-black px-4 py-1 rounded-full text-sm font-bold">
                    MOST POPULAR
                </span>

                <h3 class="text-3xl font-bold">
                    Premium
                </h3>

                <p class="text-blue-100 mt-3">
                    Unlimited productivity for everyone.
                </p>

                <div class="mt-8">

                    <span class="text-6xl font-black">
                        Rp49K
                    </span>

                    <span class="text-xl">
                        /month
                    </span>

                </div>

                <ul class="space-y-5 mt-10 text-lg">

               <li>🚀 Unlimited Workspaces</li>

    <li>🚀 Unlimited Projects</li>

    <li>🚀 Unlimited Tasks</li>

    <li>📊 Advanced Analytics</li>

    <li>🕒 Activity Timeline</li>

    <li>🔍 Advanced Search &amp; Filter</li>

    <li>📅 Calendar View</li>
    
    <li>📄 Export PDF</li>

                </ul>

                <a href="{{ route('register') }}"
                   class="btn-light w-full mt-10">

                    Upgrade Now

                </a>

            </div>

        </div>

    </div>

</section>

<!-- ================= CTA ================= -->

<section id="about" class="py-32">
    
<div class="glass-card max-w-5xl mx-auto px-10 py-16 text-center">

        <h2 class="section-title">

    Ready to organize your work?

</h2>

<p class="text-slate-300 mt-6 leading-9 max-w-3xl mx-auto">

    TaskFlow is a modern Project Management SaaS built with
    Laravel 12, Tailwind CSS, and MySQL.

    It helps students, freelancers, and small teams organize
    their work by managing Workspaces, Projects, and Tasks
    in one simple, clean, and productive dashboard.

</p>

<a href="{{ route('register') }}"
   class="btn-primary mt-10 inline-block">

    Get Started Free

</a>
    </div>

</section>

<!-- ================= FOOTER ================= -->

<footer id="footer"
class="border-t border-white/5 bg-transparent text-slate-400">

    <div class="max-w-7xl mx-auto px-6 py-16">

        <div class="grid md:grid-cols-2 gap-12">

            <div>

                <h2 class="text-3xl font-bold gradient-text">

                    TaskFlow

                </h2>

                <p class="mt-5 leading-8">

                    Modern SaaS Project Management built with
                    Laravel 12, Tailwind CSS and MySQL.

                </p>

            </div>

            <div>

                <h3 class="text-xl font-semibold text-white mb-5">

                    Navigation

                </h3>

                <ul class="space-y-3">

                    <li>
                        <a href="#features" class="hover:text-white">
                            Features
                        </a>
                    </li>

                    <li>
                        <a href="#workflow" class="hover:text-white">
                            Workflow
                        </a>
                    </li>

                    <li>
                        <a href="#pricing" class="hover:text-white">
                            Pricing
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('login') }}" class="hover:text-white">
                            Login
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('register') }}" class="hover:text-white">
                            Register
                        </a>
                    </li>

                </ul>

            </div>

        </div>

        <div class="border-t border-white/10 mt-12 pt-8 text-center">

            © {{ date('Y') }} TaskFlow SaaS. All Rights Reserved.

        </div>

    </div>

</footer>


</body>
</html>