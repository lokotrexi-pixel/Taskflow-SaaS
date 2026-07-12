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