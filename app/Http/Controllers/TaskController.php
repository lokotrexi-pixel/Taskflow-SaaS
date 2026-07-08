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