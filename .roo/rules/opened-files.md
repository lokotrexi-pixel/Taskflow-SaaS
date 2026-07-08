# Opened Files
## File Name
app\Http\Controllers\ProjectController.php
## File Content
<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $workspaceId = session('active_workspace_id');

        $projects = Project::with('workspace')
            ->whereHas('workspace', function ($query) use ($workspaceId) {

                $query->where('user_id', Auth::id());

                if ($workspaceId) {
                    $query->where('id', $workspaceId);
                }

            })
            ->latest()
            ->paginate(10);


        return view('projects.index', compact('projects'));
    }


    public function create()
    {
        $workspaceId = session('active_workspace_id');


        if (!$workspaceId) {

            return redirect()
                ->route('workspaces.index')
                ->with('error', 'Pilih Workspace terlebih dahulu.');

        }


        $workspace = Workspace::where('id', $workspaceId)
            ->where('user_id', Auth::id())
            ->firstOrFail();


        if ($workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 This workspace requires Premium access.');

        }


        $projectCount = Project::where('workspace_id', $workspaceId)
            ->count();


        // Basic maksimal 2 project
        if (!Auth::user()->is_premium && $projectCount >= 2) {

            return redirect()
                ->route('pricing.index')
                ->with('error', 'You have reached the Basic plan limit. Upgrade to Premium to create more projects.');

        }


        return view('projects.create');
    }


    public function store(Request $request)
    {
        $workspaceId = session('active_workspace_id');


        if (!$workspaceId) {

            return redirect()
                ->route('workspaces.index')
                ->with('error', 'Pilih Workspace terlebih dahulu.');

        }


        $workspace = Workspace::where('id', $workspaceId)
            ->where('user_id', Auth::id())
            ->firstOrFail();


        if ($workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 This workspace requires Premium access.');

        }


        $projectCount = Project::where('workspace_id', $workspaceId)
            ->count();


        if (!Auth::user()->is_premium && $projectCount >= 2) {

            return redirect()
                ->route('pricing.index')
                ->with('error', 'You have reached the Basic plan limit. Upgrade to Premium to create more projects.');

        }


        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required',
        ]);


        Project::create([
            'workspace_id' => $workspace->id,
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
        ]);


        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }


    public function show(Project $project)
    {
        $workspaceId = session('active_workspace_id');


        abort_if(
            $project->workspace->user_id != Auth::id() ||
            ($workspaceId && $project->workspace_id != $workspaceId),
            403
        );


        if ($project->workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 This project belongs to a Premium workspace.');

        }


        $project->load('workspace', 'tasks');


        return view('projects.show', compact('project'));
    }


    public function edit(Project $project)
    {
        $workspaceId = session('active_workspace_id');


        abort_if(
            $project->workspace->user_id != Auth::id() ||
            ($workspaceId && $project->workspace_id != $workspaceId),
            403
        );


        if ($project->workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 Upgrade to Premium to edit this project.');

        }


        return view('projects.edit', compact('project'));
    }


    public function update(Request $request, Project $project)
    {
        $workspaceId = session('active_workspace_id');


        abort_if(
            $project->workspace->user_id != Auth::id() ||
            ($workspaceId && $project->workspace_id != $workspaceId),
            403
        );


        if ($project->workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 Upgrade to Premium to update this project.');

        }


        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required',
        ]);


        $project->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
        ]);


        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil diupdate.');
    }


    public function destroy(Project $project)
    {
        $workspaceId = session('active_workspace_id');


        abort_if(
            $project->workspace->user_id != Auth::id() ||
            ($workspaceId && $project->workspace_id != $workspaceId),
            403
        );


        if ($project->workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 Upgrade to Premium to delete this project.');

        }


        $project->delete();


        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }
}
# Opened Files
## File Name
database\migrations\2026_07_05_132311_create_tasks_table.php
## File Content
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('title');
            $table->text('description')->nullable();

            $table->enum('status', ['todo', 'doing', 'done'])
                ->default('todo');

            $table->date('deadline')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
# Opened Files
## File Name
database\migrations\2026_07_05_064541_create_workspaces_table.php
## File Content
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workspaces', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');

            $table->text('description')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workspaces');
    }
};
# Opened Files
## File Name
database\migrations\2026_07_07_202341_add_is_premium_to_workspaces_table.php
## File Content
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workspaces', function (Blueprint $table) {

            $table->boolean('is_premium')
                ->default(false)
                ->after('description');

        });
    }


    public function down(): void
    {
        Schema::table('workspaces', function (Blueprint $table) {

            $table->dropColumn('is_premium');

        });
    }
};
# Opened Files
## File Name
database\migrations\2026_07_09_011258_add_is_premium_to_users_table.php
## File Content
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->boolean('is_premium')
                ->default(false)
                ->after('password');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn('is_premium');

        });
    }
};
# Opened Files
## File Name
resources\views\layouts\app.blade.php
## File Content
<head>
    <meta charset="UTF-8">

    <title>TaskFlow SaaS</title>

    <script src="https://cdn.tailwindcss.com"></script>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-gray-100">

<div class="bg-white shadow">

    <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">

        <!-- Logo -->
        <div class="text-xl font-bold">
            <a href="{{ route('dashboard') }}">
                TaskFlow SaaS
            </a>
        </div>

        <!-- Right Menu -->
        <div class="flex items-center gap-4">

            @php
                $workspaces = \App\Models\Workspace::where('user_id', Auth::id())->get();
                $activeWorkspaceId = session('active_workspace_id');
            @endphp

            <!-- Workspace Switch -->
            <form method="POST" action="{{ route('workspace.switch') }}">
                @csrf

                <select
                    name="workspace_id"
                    onchange="this.form.submit()"
                    class="border rounded px-3 py-1 text-sm">

                    @foreach($workspaces as $ws)
                        <option
                            value="{{ $ws->id }}"
                            {{ $activeWorkspaceId == $ws->id ? 'selected' : '' }}>
                            {{ $ws->name }}
                        </option>
                    @endforeach

                </select>

            </form>

            <!-- User -->
            <span class="text-sm text-gray-700">
                {{ Auth::user()->name }}
            </span>

            <a
                href="{{ route('profile.edit') }}"
                class="text-blue-600 hover:underline text-sm">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">

                    Logout

                </button>
            </form>

        </div>

    </div>

</div>

<main class="p-6">
    {{ $slot }}
</main>

</body>
</html>
# Opened Files
## File Name
routes\web.php
## File Content
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WorkspaceSwitchController;
use App\Http\Controllers\PricingController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
})->name('landing');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (SAAS CORE)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | WORKSPACE
    |--------------------------------------------------------------------------
    */

    Route::resource('workspaces', WorkspaceController::class);


    /*
    |--------------------------------------------------------------------------
    | WORKSPACE SWITCH (🔥 PENTING SAAS)
    |--------------------------------------------------------------------------
    */

    Route::post('/workspace/switch', [WorkspaceSwitchController::class, 'switch'])
        ->name('workspace.switch');


    /*
    |--------------------------------------------------------------------------
    | PROJECT
    |--------------------------------------------------------------------------
    */

    Route::resource('projects', ProjectController::class);


    /*
    |--------------------------------------------------------------------------
    | TASK
    |--------------------------------------------------------------------------
    */

    Route::resource('tasks', TaskController::class);


    /*
    |--------------------------------------------------------------------------
    | PRICING / PREMIUM DEMO
    |--------------------------------------------------------------------------
    */

    Route::get('/pricing', [PricingController::class, 'index'])
        ->name('pricing.index');

    Route::post('/pricing/upgrade', [PricingController::class, 'upgrade'])
        ->name('pricing.upgrade');

    Route::post('/pricing/basic', [PricingController::class, 'basic'])
        ->name('pricing.basic');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});
# Opened Files
## File Name
resources\views\pricing\index.blade.php
## File Content
<x-app-layout>

@if(session('error'))
    <div class="max-w-6xl mx-auto mt-6">
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    </div>
@endif


@if(session('success'))
    <div class="max-w-6xl mx-auto mt-6">
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    </div>
@endif


<div class="max-w-7xl mx-auto">

    <h1 class="text-3xl font-bold mb-2">
        Pricing
    </h1>

    <p class="text-gray-500 mb-8">
        Choose the plan that fits your needs.
    </p>


    <div class="grid md:grid-cols-2 gap-8">


        <!-- BASIC -->

        <div class="bg-white rounded-xl shadow p-8 border">

            <h2 class="text-2xl font-bold">
                Basic
            </h2>

            <p class="text-gray-500 mb-6">
                Free
            </p>


            <ul class="space-y-3">

                <li>✅ 1 Workspace</li>

                <li>✅ 2 Projects</li>

                <li>✅ 5 Tasks</li>

                <li>✅ Dashboard</li>

                <li>✅ Search</li>

                <li>✅ Workspace Switching</li>

            </ul>


            @if(auth()->user()->is_premium)

                <form method="POST" action="{{ route('pricing.basic') }}">
                    @csrf

                    <button
                        class="mt-8 w-full bg-gray-200 text-gray-700 font-semibold py-3 rounded-lg hover:bg-gray-300">

                        Back to Basic

                    </button>

                </form>

            @else

                <button
                    class="mt-8 w-full bg-gray-300 text-gray-700 py-3 rounded-lg cursor-default">

                    Current Plan

                </button>

            @endif


        </div>



        <!-- PREMIUM -->

        <div class="bg-indigo-600 text-white rounded-xl shadow-lg p-8">


            <h2 class="text-2xl font-bold">
                Premium
            </h2>


            <p class="mb-6">
                Rp49.000 / month
            </p>



            <ul class="space-y-3">

                <li>🚀 Unlimited Workspace</li>

                <li>🚀 Unlimited Project</li>

                <li>🚀 Unlimited Task</li>

                <li>📊 Dashboard Analytics</li>

                <li>📄 Export PDF</li>

                <li>🎨 Custom Theme</li>

                <li>💬 Priority Support</li>

            </ul>



            @if(auth()->user()->is_premium)

                <button
                    class="mt-8 w-full bg-white text-indigo-700 font-semibold py-3 rounded-lg cursor-default">

                    Premium Active 🎉

                </button>

            @else


                <form method="POST" action="{{ route('pricing.upgrade') }}">

                    @csrf

                    <button
                        type="submit"
                        class="mt-8 w-full bg-white text-indigo-700 font-semibold py-3 rounded-lg hover:bg-gray-100">

                        Upgrade Now

                    </button>

                </form>


            @endif



            <p class="text-xs mt-4 text-indigo-100">
                Demo Version - Payment Gateway Coming Soon
            </p>


        </div>


    </div>


</div>


</x-app-layout>
# Opened Files
## File Name
app\Http\Controllers\ProfileController.php
## File Content
<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

# Opened Files
## File Name
app\Http\Controllers\TaskController.php
## File Content
<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $workspaceId = session('active_workspace_id');

        $tasks = Task::with(['project.workspace'])
            ->whereHas('project.workspace', function ($query) use ($workspaceId) {

                $query->where('user_id', Auth::id());

                if ($workspaceId) {
                    $query->where('id', $workspaceId);
                }

            })
            ->latest()
            ->paginate(10);


        return view('tasks.index', compact('tasks'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $workspaceId = session('active_workspace_id');


        if (!$workspaceId) {

            return redirect()
                ->route('workspaces.index')
                ->with('error', 'Pilih Workspace terlebih dahulu.');

        }


        $workspace = Workspace::where('id', $workspaceId)
            ->where('user_id', Auth::id())
            ->firstOrFail();


        if ($workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 This workspace requires Premium access.');

        }


        $taskCount = Task::whereHas('project', function ($query) use ($workspaceId) {

            $query->where('workspace_id', $workspaceId);

        })->count();



        // Basic maksimal 5 task
        if (!Auth::user()->is_premium && $taskCount >= 5) {

            return redirect()
                ->route('pricing.index')
                ->with('error', 'You have reached the Basic plan limit. Upgrade to Premium to create more tasks.');

        }


        $projects = Project::whereHas('workspace', function ($query) use ($workspaceId) {

            $query->where('user_id', Auth::id());

            if ($workspaceId) {
                $query->where('id', $workspaceId);
            }

        })->get();



        if ($projects->isEmpty()) {

            return redirect()
                ->route('projects.index')
                ->with('error', 'Tidak ada Project. Silakan buat Project terlebih dahulu.');

        }


        return view('tasks.create', compact('projects'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $workspaceId = session('active_workspace_id');


        if (!$workspaceId) {

            return redirect()
                ->route('workspaces.index')
                ->with('error', 'Pilih Workspace terlebih dahulu.');

        }


        $workspace = Workspace::where('id', $workspaceId)
            ->where('user_id', Auth::id())
            ->firstOrFail();


        if ($workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 This workspace requires Premium access.');

        }


        $taskCount = Task::whereHas('project', function ($query) use ($workspaceId) {

            $query->where('workspace_id', $workspaceId);

        })->count();



        if (!Auth::user()->is_premium && $taskCount >= 5) {

            return redirect()
                ->route('pricing.index')
                ->with('error', 'You have reached the Basic plan limit. Upgrade to Premium to create more tasks.');

        }



        $request->validate([

            'project_id' => 'required|exists:projects,id',

            'title' => 'required|max:255',

            'description' => 'nullable',

            'status' => 'required|in:todo,doing,done',

            'deadline' => 'nullable|date',

        ]);



        $project = Project::whereHas('workspace', function ($query) use ($workspaceId) {

            $query->where('user_id', Auth::id());

            if ($workspaceId) {
                $query->where('id', $workspaceId);
            }

        })
        ->where('id', $request->project_id)
        ->firstOrFail();



        Task::create([

            'project_id' => $project->id,

            'title' => $request->title,

            'description' => $request->description,

            'status' => $request->status,

            'deadline' => $request->deadline,

        ]);



        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task berhasil ditambahkan.');
    }



    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $workspaceId = session('active_workspace_id');


        abort_if(

            $task->project->workspace->user_id != Auth::id() ||

            ($workspaceId && $task->project->workspace_id != $workspaceId),

            403

        );



        if ($task->project->workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 This task belongs to a Premium workspace.');

        }



        $task->load('project.workspace');


        return view('tasks.show', compact('task'));
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $workspaceId = session('active_workspace_id');


        abort_if(

            $task->project->workspace->user_id != Auth::id() ||

            ($workspaceId && $task->project->workspace_id != $workspaceId),

            403

        );



        if ($task->project->workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 Upgrade to Premium to edit this task.');

        }



        $projects = Project::whereHas('workspace', function ($query) use ($workspaceId) {

            $query->where('user_id', Auth::id());

            if ($workspaceId) {
                $query->where('id', $workspaceId);
            }

        })->get();



        return view('tasks.edit', compact('task', 'projects'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $workspaceId = session('active_workspace_id');


        abort_if(

            $task->project->workspace->user_id != Auth::id() ||

            ($workspaceId && $task->project->workspace_id != $workspaceId),

            403

        );



        if ($task->project->workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 Upgrade to Premium to update this task.');

        }



        $request->validate([

            'project_id' => 'required|exists:projects,id',

            'title' => 'required|max:255',

            'description' => 'nullable',

            'status' => 'required|in:todo,doing,done',

            'deadline' => 'nullable|date',

        ]);



        $project = Project::whereHas('workspace', function ($query) use ($workspaceId) {

            $query->where('user_id', Auth::id());

            if ($workspaceId) {
                $query->where('id', $workspaceId);
            }

        })
        ->where('id', $request->project_id)
        ->firstOrFail();



        $task->update([

            'project_id' => $project->id,

            'title' => $request->title,

            'description' => $request->description,

            'status' => $request->status,

            'deadline' => $request->deadline,

        ]);



        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task berhasil diupdate.');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $workspaceId = session('active_workspace_id');


        abort_if(

            $task->project->workspace->user_id != Auth::id() ||

            ($workspaceId && $task->project->workspace_id != $workspaceId),

            403

        );



        if ($task->project->workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 Upgrade to Premium to delete this task.');

        }



        $task->delete();



        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task berhasil dihapus.');
    }
}
# Opened Files
## File Name
database\migrations\2026_07_05_064543_create_projects_table.php
## File Content
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {

            $table->id();

            // Relasi ke workspace (SaaS multi-workspace)
            $table->foreignId('workspace_id')
                ->constrained()
                ->cascadeOnDelete()
                ->index();

            // Nama project
            $table->string('name');

            // Deskripsi project (opsional)
            $table->text('description')->nullable();

            // Status project (opsional tapi sangat berguna)
            $table->enum('status', ['active', 'archived'])
                ->default('active')
                ->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
# Opened Files
## File Name
resources\views\profile\edit.blade.php
## File Content
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

# Opened Files
## File Name
resources\views\profile\partials\delete-user-form.blade.php
## File Content
<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Delete Account') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="{{ __('Password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Delete Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>

# Opened Files
## File Name
resources\js\app.js
## File Content


import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

