<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua workspace user
        $workspaces = Workspace::where('user_id', Auth::id())->get();

        $isPremium = Auth::user()->is_premium;

        // Set default workspace jika belum ada
        if (!session()->has('active_workspace_id') && $workspaces->count() > 0) {

            $defaultWorkspace = $isPremium
                ? $workspaces->first()
                : $workspaces->where('is_premium', false)->first();

            if ($defaultWorkspace) {
                session([
                    'active_workspace_id' => $defaultWorkspace->id
                ]);
            }
        }

        $activeWorkspaceId = session('active_workspace_id');

        /*
        |--------------------------------------------------------------------------
        | Validasi Active Workspace
        |--------------------------------------------------------------------------
        */

        $activeWorkspace = Workspace::where('id', $activeWorkspaceId)
            ->where('user_id', Auth::id())
            ->first();

        // Jika workspace aktif tidak ada ATAU Premium saat user Basic
        if (
            !$activeWorkspace ||
            (!$isPremium && $activeWorkspace->is_premium)
        ) {

            $activeWorkspace = Workspace::where('user_id', Auth::id())
                ->where('is_premium', false)
                ->orderBy('id')
                ->first();

            if ($activeWorkspace) {

                session([
                    'active_workspace_id' => $activeWorkspace->id
                ]);

                $activeWorkspaceId = $activeWorkspace->id;

            } else {

                session()->forget('active_workspace_id');
                $activeWorkspaceId = null;

            }
        }

        /*
        |--------------------------------------------------------------------------
        | Workspace Aktif
        |--------------------------------------------------------------------------
        */

        $activeWorkspaceIds = Workspace::where('user_id', Auth::id())
            ->when($activeWorkspaceId, function ($query) use ($activeWorkspaceId) {
                $query->where('id', $activeWorkspaceId);
            })
            ->pluck('id');

        /*
        |--------------------------------------------------------------------------
        | Project Aktif
        |--------------------------------------------------------------------------
        */

        $projectIds = Project::whereIn('workspace_id', $activeWorkspaceIds)
            ->pluck('id');

        /*
        |--------------------------------------------------------------------------
        | Statistik
        |--------------------------------------------------------------------------
        */

        $totalWorkspace = $workspaces->count();

        $totalProject = Project::whereIn('workspace_id', $activeWorkspaceIds)
            ->count();

        $activeProject = Project::whereIn('workspace_id', $activeWorkspaceIds)
            ->where('status', 'active')
            ->count();

        $archivedProject = Project::whereIn('workspace_id', $activeWorkspaceIds)
            ->where('status', 'archived')
            ->count();

        $totalTask = Task::whereIn('project_id', $projectIds)
            ->count();

        $todoTask = Task::whereIn('project_id', $projectIds)
            ->where('status', 'todo')
            ->count();

        $doingTask = Task::whereIn('project_id', $projectIds)
            ->where('status', 'doing')
            ->count();

        $doneTask = Task::whereIn('project_id', $projectIds)
            ->where('status', 'done')
            ->count();

        /*
|--------------------------------------------------------------------------
| Recent Data
|--------------------------------------------------------------------------
*/

$recentProjects = Project::whereIn('workspace_id', $activeWorkspaceIds)
    ->latest()
    ->take(5)
    ->get();

$recentTasks = Task::whereIn('project_id', $projectIds)
    ->latest()
    ->take(5)
    ->get();

/*
|--------------------------------------------------------------------------
| Activity Timeline
|--------------------------------------------------------------------------
*/

$activities = collect()

    ->merge(

        $recentProjects->map(function ($project) {

            return [
                'type' => 'project',
                'title' => $project->name,
                'time' => $project->created_at,
            ];

        })

    )

    ->merge(

        $recentTasks->map(function ($task) {

            return [
                'type' => 'task',
                'title' => $task->title,
                'time' => $task->created_at,
            ];

        })

    )

    ->sortByDesc('time')
    ->take(8);

        /*
        |--------------------------------------------------------------------------
        | Premium Animation
        |--------------------------------------------------------------------------
        */

        $premiumAnimation = session('premium_animation', false);

        if ($premiumAnimation) {
            session()->forget('premium_animation');
        }

        return view('dashboard', compact(
            'workspaces',
            'activeWorkspaceId',

            'totalWorkspace',
            'totalProject',
            'activeProject',
            'archivedProject',

            'totalTask',
            'todoTask',
            'doingTask',
            'doneTask',

            'recentProjects',
            'recentTasks',
            'activities',

            'isPremium',
            'premiumAnimation'
        ));
    }
}