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
    public function __construct()
    {
        $this->middleware('auth');
    }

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
        $project->load('workspace');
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


        $project->load('tasks');


        return view('projects.show', compact('project'));
    }


    public function edit(Project $project)
    {
        $project->load('workspace');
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
        $project->load('workspace');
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
        $project->load('workspace');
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
