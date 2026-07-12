# Opened Files
## File Name
composer.json
## File Content
{
    "$schema": "https://getcomposer.org/schema.json",
    "name": "laravel/laravel",
    "type": "project",
    "description": "The skeleton application for the Laravel framework.",
    "keywords": ["laravel", "framework"],
    "license": "MIT",
    "require": {
        "php": "^8.3",
        "barryvdh/laravel-dompdf": "^3.1",
        "laravel/framework": "^13.8",
        "laravel/tinker": "^3.0"
    },
    "require-dev": {
        "fakerphp/faker": "^1.23",
        "laravel/breeze": "^2.4",
        "laravel/pail": "^1.2.5",
        "laravel/pao": "^1.0.6",
        "laravel/pint": "^1.27",
        "mockery/mockery": "^1.6",
        "nunomaduro/collision": "^8.6",
        "pestphp/pest": "^4.7",
        "pestphp/pest-plugin-laravel": "^4.1"
    },
    "autoload": {
        "psr-4": {
            "App\\": "app/",
            "Database\\Factories\\": "database/factories/",
            "Database\\Seeders\\": "database/seeders/"
        }
    },
    "autoload-dev": {
        "psr-4": {
            "Tests\\": "tests/"
        }
    },
    "scripts": {
        "setup": [
            "composer install",
            "@php -r \"file_exists('.env') || copy('.env.example', '.env');\"",
            "@php artisan key:generate",
            "@php artisan migrate --force",
            "npm install --ignore-scripts",
            "npm run build"
        ],
        "dev": [
            "Composer\\Config::disableProcessTimeout",
            "npx concurrently -c \"#93c5fd,#c4b5fd,#fb7185,#fdba74\" \"php artisan serve\" \"php artisan queue:listen --tries=1 --timeout=0\" \"php artisan pail --timeout=0\" \"npm run dev\" --names=server,queue,logs,vite --kill-others"
        ],
        "test": [
            "@php artisan config:clear --ansi @no_additional_args",
            "@php artisan test"
        ],
        "post-autoload-dump": [
            "Illuminate\\Foundation\\ComposerScripts::postAutoloadDump",
            "@php artisan package:discover --ansi"
        ],
        "post-update-cmd": [
            "@php artisan vendor:publish --tag=laravel-assets --ansi --force"
        ],
        "post-root-package-install": [
            "@php -r \"file_exists('.env') || copy('.env.example', '.env');\""
        ],
        "post-create-project-cmd": [
            "@php artisan key:generate --ansi",
            "@php -r \"file_exists('database/database.sqlite') || touch('database/database.sqlite');\"",
            "@php artisan migrate --graceful --ansi"
        ],
        "pre-package-uninstall": [
            "Illuminate\\Foundation\\ComposerScripts::prePackageUninstall"
        ]
    },
    "extra": {
        "laravel": {
            "dont-discover": []
        }
    },
    "config": {
        "optimize-autoloader": true,
        "preferred-install": "dist",
        "sort-packages": true,
        "allow-plugins": {
            "pestphp/pest-plugin": true,
            "php-http/discovery": true
        }
    },
    "minimum-stability": "stable",
    "prefer-stable": true
}

# Opened Files
## File Name
resources\js\app.js
## File Content
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

import './robot';

import Lenis from 'lenis';

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

// Register GSAP Plugin
gsap.registerPlugin(ScrollTrigger);

// Global
window.Chart = Chart;
window.gsap = gsap;

// Alpine
window.Alpine = Alpine;
Alpine.start();

/*
|--------------------------------------------------------------------------
| Smooth Scroll (Lenis)
|--------------------------------------------------------------------------
*/

const lenis = new Lenis({
    duration: 1.2,
    smoothWheel: true,
    wheelMultiplier: 1,
    touchMultiplier: 1.5,
});

function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
}

requestAnimationFrame(raf);

window.lenis = lenis;

/*
|--------------------------------------------------------------------------
| Global Animation
|--------------------------------------------------------------------------
*/

window.addEventListener("load", () => {

    // Hero Animation
    gsap.from(".hero-title", {
        y: 60,
        opacity: 0,
        duration: 1,
        ease: "power3.out"
    });

    gsap.from(".hero-text", {
        y: 40,
        opacity: 0,
        duration: 1,
        delay: 0.2,
        ease: "power3.out"
    });

    gsap.from(".hero-image", {
        x: 80,
        opacity: 0,
        duration: 1,
        delay: 0.3,
        ease: "power3.out"
    });

    // Scroll Reveal
    gsap.utils.toArray(".reveal").forEach((item) => {

        gsap.fromTo(
            item,
            {
                opacity: 0,
                y: 40
            },
            {
                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: item,
                    start: "top 85%",
                    toggleActions: "play none none none"
                }
            }
        );

    });

});
/*
|--------------------------------------------------------------------------
| Hero 3D Mouse Effect
|--------------------------------------------------------------------------
*/

const hero = document.querySelector(".hero-image");

if(hero){

    window.addEventListener("mousemove",(e)=>{

        const x = (window.innerWidth / 2 - e.clientX) / 35;

        const y = (window.innerHeight / 2 - e.clientY) / 35;

        gsap.to(hero,{

            rotateY:-x,

            rotateX:y,

            duration:.5,

            ease:"power2.out"

        });

    });

}


# Opened Files
## File Name
README.md
## File Content
TaskFlow SaaS
Deskripsi Website

TaskFlow SaaS adalah aplikasi web berbasis Software as a Service (SaaS) yang digunakan untuk mengelola workspace, project, dan task secara online.

Aplikasi ini membantu pengguna seperti mahasiswa, freelancer, atau tim kecil dalam mengatur pekerjaan, deadline, serta melihat progress pekerjaan melalui dashboard.

Tech Stack
Backend
PHP 8.5 → Bahasa pemrograman backend
Laravel 13 → Framework utama untuk backend, routing, controller, database, dan sistem aplikasi
Laravel Breeze → Authentication (Login, Register, Profile)
Frontend
Blade Template → Membuat tampilan halaman Laravel
Tailwind CSS → Styling dan desain UI modern
Alpine.js → Interaksi UI seperti dropdown workspace
JavaScript → Animasi dan fitur interaktif
Library
GSAP → Animasi website dan scroll animation
Lenis → Smooth scrolling
Three.js → Menampilkan robot 3D pada landing page
Chart.js → Grafik analytics dashboard
Lucide → Icon UI
Laravel DomPDF → Export laporan ke PDF
Database

Menggunakan database relational dengan Laravel Migration.

Struktur utama:

Users

Menyimpan data pengguna.

Workspaces

Menyimpan ruang kerja pengguna.

Relasi:

User
 |
 |
Workspace
Projects

Menyimpan project dalam workspace.

Tasks

Menyimpan daftar pekerjaan dalam project.

Relasi:

Workspace
    |
 Projects
    |
 Tasks

Database dikelola menggunakan Laravel Eloquent ORM.

Fitur Website
Authentication
Register
Login
Logout
Profile Management
Dashboard
Total workspace
Total project
Total task
Task progress
Analytics chart
Workspace Management
Create workspace
Edit workspace
Delete workspace
Switch workspace
Premium workspace system
Project Management
Create project
Edit project
Delete project
Task Management
Create task
Edit task
Delete task
Deadline
Status task
Premium Features
Unlimited workspace
Unlimited project
Unlimited task
Analytics
Calendar view
Export PDF
Landing Page
Modern SaaS UI
3D Robot Assistant
Animation effect
Pricing section
Tools Development
VS Code → Code editor
XAMPP → Local server
Composer → PHP dependency manager
NPM → JavaScript dependency manager
Vite → Frontend build tool
GitHub → Version control
# Opened Files
## File Name
resources\views\auth\forgot-password.blade.php
## File Content
<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

# Opened Files
## File Name
package.json
## File Content
{
    "$schema": "https://www.schemastore.org/package.json",
    "private": true,
    "type": "module",
    "scripts": {
        "build": "vite build",
        "dev": "vite"
    },
    "devDependencies": {
        "@tailwindcss/forms": "^0.5.2",
        "@tailwindcss/vite": "^4.0.0",
        "alpinejs": "^3.4.2",
        "autoprefixer": "^10.4.2",
        "concurrently": "^9.0.1",
        "laravel-vite-plugin": "^3.1",
        "postcss": "^8.4.31",
        "tailwindcss": "^3.1.0",
        "vite": "^8.0.0"
    },
    "dependencies": {
        "chart.js": "^4.5.1",
        "gsap": "^3.15.0",
        "lenis": "^1.3.25",
        "lucide": "^1.23.0",
        "three": "^0.185.1"
    }
}

