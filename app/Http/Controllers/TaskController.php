<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $workspaceId = session('active_workspace_id');


    if (!$workspaceId) {

        return redirect()
            ->route('workspaces.index')
            ->with('error', 'Pilih Workspace terlebih dahulu.');

    }



    // Premium Feature: Advanced Search & Filter
    if (
        !Auth::user()->is_premium &&
        (
            $request->filled('search') ||
            $request->filled('status') ||
            $request->filled('project')
        )
    ) {

        return redirect()
            ->route('pricing.index')
            ->with(
                'error',
                '🔒 Advanced Search & Filter is available only for Premium users.'
            );

    }



    // Ambil project sesuai workspace aktif
    $projects = Project::whereHas('workspace', function ($query) use ($workspaceId) {

        $query->where('user_id', Auth::id())
              ->where('id', $workspaceId);

    })
    ->orderBy('name')
    ->get();



    // Ambil task sesuai workspace aktif
    $tasks = Task::with(['project.workspace'])

        ->whereHas('project.workspace', function ($query) use ($workspaceId) {

            $query->where('user_id', Auth::id())
                  ->where('id', $workspaceId);

        })


        // Premium Search
        ->when($request->filled('search'), function ($query) use ($request) {

            $query->where('title', 'like', '%' . $request->search . '%');

        })


        // Premium Filter Status
        ->when($request->filled('status'), function ($query) use ($request) {

            $query->where('status', $request->status);

        })


        // Premium Filter Project
        ->when($request->filled('project'), function ($query) use ($request, $workspaceId) {

            $query->where('project_id', $request->project)

                ->whereHas('project', function ($q) use ($workspaceId) {

                    if ($workspaceId) {

                        $q->where('workspace_id', $workspaceId);

                    }

                });

        })


        ->latest()

        ->paginate(10)

        ->withQueryString();



    return view('tasks.index', compact(
        'tasks',
        'projects'
    ));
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
            ->with(
                'error',
                '🔒 This workspace requires Premium access.'
            );

    }

    $taskCount = Task::whereHas('project', function ($query) use ($workspaceId) {

        $query->where('workspace_id', $workspaceId);

    })->count();

    if (!Auth::user()->is_premium && $taskCount >= 5) {

        return redirect()
            ->route('pricing.index')
            ->with(
                'error',
                'You have reached the Basic plan limit. Upgrade to Premium to create more tasks.'
            );

    }

    $projects = Project::whereHas('workspace', function ($query) use ($workspaceId) {

        $query->where('user_id', Auth::id())
              ->where('id', $workspaceId);

    })
    ->orderBy('name')
    ->get();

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
        $task->load('project.workspace');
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



        $task->load('project');


        return view('tasks.show', compact('task'));
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $task->load('project.workspace');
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
        $task->load('project.workspace');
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
        $task->load('project.workspace');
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