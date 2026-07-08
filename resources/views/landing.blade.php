<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TaskFlow SaaS</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-slate-50 text-gray-800 scroll-smooth">

<!-- ================= NAVBAR ================= -->

<nav class="fixed top-0 left-0 w-full bg-white/80 backdrop-blur-lg border-b border-gray-200 z-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="h-20 flex items-center justify-between">

            <a href="/" class="text-3xl font-extrabold text-blue-600">
                TaskFlow
            </a>

            <div class="hidden lg:flex items-center gap-8 font-medium">

                <a href="#features" class="hover:text-blue-600 transition">
                    Features
                </a>

                <a href="#workflow" class="hover:text-blue-600 transition">
                    Workflow
                </a>

                <a href="#pricing" class="hover:text-blue-600 transition">
                    Pricing
                </a>

                <a href="#about" class="hover:text-blue-600 transition">
                    About
                </a>

                <a href="{{ route('login') }}"
                    class="hover:text-blue-600 transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition shadow-lg">

                    Get Started

                </a>

            </div>

        </div>

    </div>

</nav>

<!-- ================= HERO ================= -->

<section class="pt-40 pb-28 overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-20 items-center">

            <!-- LEFT -->

            <div>

                <span
                    class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 px-5 py-2 rounded-full font-semibold">

                    🚀 Modern SaaS Project Management

                </span>

                <h1 class="text-6xl font-extrabold leading-tight mt-8">

                    Organize your

                    <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">

                        Workspace,

                    </span>

                    Projects & Tasks

                    beautifully.

                </h1>

                <p class="mt-8 text-xl leading-9 text-gray-600">

                    TaskFlow helps students, freelancers and teams
                    manage projects, deadlines and daily work with
                    a modern, fast and intuitive SaaS experience.

                </p>

                <div class="flex gap-5 mt-12">

                    <a href="{{ route('register') }}"
                        class="bg-blue-600 hover:bg-blue-700 transition text-white px-8 py-4 rounded-xl font-semibold shadow-lg">

                        Get Started

                    </a>

                    <a href="#pricing"
                        class="border border-gray-300 hover:bg-white px-8 py-4 rounded-xl font-semibold transition">

                        View Pricing

                    </a>

                </div>

            </div>

            <!-- RIGHT -->

            <div>

                <div
                    class="bg-white rounded-3xl shadow-2xl p-8 border border-gray-100">

                    <div class="flex justify-between items-center mb-8">

                        <h2 class="text-2xl font-bold">

                            Dashboard Preview

                        </h2>

                        <span
                            class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                            Live Demo

                        </span>

                    </div>

                    <div class="grid grid-cols-2 gap-5">

                        <div
                            class="bg-blue-50 rounded-2xl p-6 hover:scale-105 transition">

                            <p class="text-gray-500">

                                Workspace

                            </p>

                            <h3 id="workspaceCount"
                                class="text-5xl font-bold mt-3 text-blue-600">

                                0

                            </h3>

                        </div>

                        <div
                            class="bg-green-50 rounded-2xl p-6 hover:scale-105 transition">

                            <p class="text-gray-500">

                                Projects

                            </p>

                            <h3 id="projectCount"
                                class="text-5xl font-bold mt-3 text-green-600">

                                0

                            </h3>

                        </div>

                        <div
                            class="bg-yellow-50 rounded-2xl p-6 hover:scale-105 transition">

                            <p class="text-gray-500">

                                Tasks

                            </p>

                            <h3 id="taskCount"
                                class="text-5xl font-bold mt-3 text-yellow-600">

                                0

                            </h3>

                        </div>

                        <div
                            class="bg-purple-50 rounded-2xl p-6 hover:scale-105 transition">

                            <p class="text-gray-500">

                                Completed

                            </p>

                            <h3 id="doneCount"
                                class="text-5xl font-bold mt-3 text-purple-600">

                                0

                            </h3>

                        </div>

                    </div>

                    <div class="mt-10">

                        <div
                            class="flex justify-between font-semibold mb-3">

                            <span>

                                Project Progress

                            </span>

                            <span id="progressText">

                                0%

                            </span>

                        </div>

                        <div
                            class="h-4 bg-gray-200 rounded-full overflow-hidden">

                            <div id="progressBar"
                                class="bg-gradient-to-r from-blue-600 to-indigo-600 h-4 rounded-full"
                                style="width:0%">

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- ================= FEATURES ================= -->

<section id="features" class="py-28 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-20">

            <span class="text-blue-600 font-bold uppercase tracking-[0.25em] text-sm">

                Features

            </span>

            <h2 class="text-5xl font-extrabold mt-5">

                Everything you need to stay productive

            </h2>

            <p class="text-gray-500 text-xl mt-6 max-w-3xl mx-auto leading-9">

                Organize your academic, freelance and personal work
                with a clean and modern workspace.

            </p>

        </div>

        <div class="grid lg:grid-cols-3 gap-8">

            <!-- Workspace -->

            <div class="group bg-slate-50 rounded-3xl border p-10 hover:-translate-y-3 hover:shadow-2xl transition duration-500">

                <div class="w-20 h-20 rounded-3xl bg-blue-100 flex items-center justify-center text-5xl">

                    📁

                </div>

                <h3 class="text-3xl font-bold mt-8">

                    Workspace

                </h3>

                <p class="text-gray-600 leading-8 mt-5">

                    Separate your activities into different workspaces
                    such as College, Freelance, Personal or Organization.

                </p>

            </div>

            <!-- Project -->

            <div class="group bg-slate-50 rounded-3xl border p-10 hover:-translate-y-3 hover:shadow-2xl transition duration-500">

                <div class="w-20 h-20 rounded-3xl bg-green-100 flex items-center justify-center text-5xl">

                    📂

                </div>

                <h3 class="text-3xl font-bold mt-8">

                    Project

                </h3>

                <p class="text-gray-600 leading-8 mt-5">

                    Every workspace contains multiple projects with
                    Active and Archived status management.

                </p>

            </div>

            <!-- Task -->

            <div class="group bg-slate-50 rounded-3xl border p-10 hover:-translate-y-3 hover:shadow-2xl transition duration-500">

                <div class="w-20 h-20 rounded-3xl bg-purple-100 flex items-center justify-center text-5xl">

                    ✅

                </div>

                <h3 class="text-3xl font-bold mt-8">

                    Task

                </h3>

                <p class="text-gray-600 leading-8 mt-5">

                    Track every task with deadlines,
                    Todo, Doing and Done status.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- ================= WORKFLOW ================= -->

<section id="workflow" class="py-28 bg-gradient-to-b from-slate-50 to-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-20">

            <span class="text-blue-600 font-bold uppercase tracking-[0.25em] text-sm">

                Workflow

            </span>

            <h2 class="text-5xl font-extrabold mt-5">

                How TaskFlow Works

            </h2>

            <p class="text-xl text-gray-500 mt-5">

                Complete your work in three simple steps.

            </p>

        </div>

        <div class="relative grid lg:grid-cols-3 gap-10">

            <div class="hidden lg:block absolute top-14 left-1/2 -translate-x-1/2 w-3/4 h-1 bg-blue-100"></div>

            <!-- STEP 1 -->

            <div class="relative bg-white rounded-3xl shadow-xl p-10 border text-center hover:-translate-y-2 transition">

                <div class="mx-auto w-24 h-24 rounded-full bg-blue-600 text-white flex items-center justify-center text-4xl font-bold shadow-xl">

                    1

                </div>

                <h3 class="text-3xl font-bold mt-8">

                    Create Workspace

                </h3>

                <p class="text-gray-600 mt-6 leading-8">

                    Example:

                    <br>

                    <strong>College Semester 6</strong>

                </p>

            </div>

            <!-- STEP 2 -->

            <div class="relative bg-white rounded-3xl shadow-xl p-10 border text-center hover:-translate-y-2 transition">

                <div class="mx-auto w-24 h-24 rounded-full bg-blue-600 text-white flex items-center justify-center text-4xl font-bold shadow-xl">

                    2

                </div>

                <h3 class="text-3xl font-bold mt-8">

                    Add Projects

                </h3>

                <p class="text-gray-600 mt-6 leading-8">

                    Example:

                    <br>

                    <strong>Final Web Programming</strong>

                </p>

            </div>

            <!-- STEP 3 -->

            <div class="relative bg-white rounded-3xl shadow-xl p-10 border text-center hover:-translate-y-2 transition">

                <div class="mx-auto w-24 h-24 rounded-full bg-blue-600 text-white flex items-center justify-center text-4xl font-bold shadow-xl">

                    3

                </div>

                <h3 class="text-3xl font-bold mt-8">

                    Complete Tasks

                </h3>

                <p class="text-gray-600 mt-6 leading-8">

                    ERD

                    <br>

                    UI Design

                    <br>

                    CRUD

                    <br>

                    Testing

                    <br>

                    Presentation

                </p>

            </div>

        </div>

    </div>

</section>
<!-- ================= PRICING ================= -->

<section id="pricing" class="py-28 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-20">

            <span class="text-blue-600 font-bold uppercase tracking-[0.25em] text-sm">
                Pricing
            </span>

            <h2 class="text-5xl font-extrabold mt-5">
                Choose Your Plan
            </h2>

            <p class="text-xl text-gray-500 mt-5">
                Start free today and upgrade anytime.
            </p>

        </div>

        <div class="grid lg:grid-cols-2 gap-10 max-w-5xl mx-auto">

            <!-- BASIC -->

            <div class="rounded-3xl border bg-white shadow-lg p-10 hover:shadow-2xl hover:-translate-y-2 transition duration-300">

                <h3 class="text-3xl font-bold">
                    Basic
                </h3>

                <p class="text-gray-500 mt-3">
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

                    <li>✅ Dashboard</li>

                    <li>✅ CRUD Management</li>

                </ul>

                <a href="{{ route('register') }}"
                   class="block mt-10 bg-blue-600 text-center text-white py-4 rounded-xl font-semibold hover:bg-blue-700 transition">

                    Get Started

                </a>

            </div>

            <!-- PREMIUM -->

            <div class="rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-2xl p-10 relative hover:scale-105 transition duration-300">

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

                    <li>🚀 Priority Support</li>

                    <li>🚀 Lifetime Updates</li>

                </ul>

                <a href="{{ route('register') }}"
                   class="block mt-10 bg-white text-blue-700 text-center py-4 rounded-xl font-semibold hover:bg-gray-100 transition">

                    Upgrade Now

                </a>

            </div>

        </div>

    </div>

</section>

<!-- ================= CTA ================= -->

<section id="about" class="py-28 bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700">
    <div class="max-w-5xl mx-auto px-6 text-center text-white">

        <h2 class="text-5xl font-extrabold">

    Ready to organize your work?

</h2>

<p class="text-xl text-blue-100 mt-6 leading-9 max-w-3xl mx-auto">

    TaskFlow is a modern Project Management SaaS built with
    Laravel 12, Tailwind CSS, and MySQL.

    It helps students, freelancers, and small teams organize
    their work by managing Workspaces, Projects, and Tasks
    in one simple, clean, and productive dashboard.

</p>

<a href="{{ route('register') }}"
    class="inline-block mt-10 bg-white text-blue-700 px-10 py-4 rounded-xl font-bold hover:scale-105 transition">

    Get Started Free

</a>
    </div>

</section>

<!-- ================= FOOTER ================= -->

<footer id="footer" class="bg-gray-900 text-gray-300">

    <div class="max-w-7xl mx-auto px-6 py-16">

        <div class="grid md:grid-cols-2 gap-12">

            <div>

                <h2 class="text-3xl font-bold text-white">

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

        <div class="border-t border-gray-800 mt-12 pt-8 text-center">

            © {{ date('Y') }} TaskFlow SaaS. All Rights Reserved.

        </div>

    </div>

</footer>
<script>

function animateValue(id, max){

    let element = document.getElementById(id);

    let value = 0;

    let direction = 1;

    setInterval(() => {

        value += direction;

        element.innerText = value;

        if(value >= max){
            direction = -1;
        }

        if(value <= 0){
            direction = 1;
        }

    }, 60);

}

animateValue("workspaceCount",4);
animateValue("projectCount",15);
animateValue("taskCount",48);
animateValue("doneCount",36);

let progress = 0;
let progressDirection = 1;

setInterval(() => {

    progress += progressDirection;

    document.getElementById("progressText").innerText = progress + "%";
    document.getElementById("progressBar").style.width = progress + "%";

    if(progress >= 100){
        progressDirection = -1;
    }

    if(progress <= 0){
        progressDirection = 1;
    }

}, 40);

</script>

</body>
</html>