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
        $user = Auth::user();
        $workspaces = Workspace::where('user_id', $user->id)->get();

        $isPremium = $user->is_premium;

        if (!session()->has('active_workspace_id') && $workspaces->count() > 0) {
            $defaultWorkspace = $isPremium
                ? $workspaces->first()
                : $workspaces->where('is_premium', false)->first();

            if ($defaultWorkspace) {
                session(['active_workspace_id' => $defaultWorkspace->id]);
            }
        }

        $activeWorkspaceId = session('active_workspace_id');

        $activeWorkspace = Workspace::where('id', $activeWorkspaceId)
            ->where('user_id', $user->id)
            ->first();

        if (
            !$activeWorkspace ||
            (!$isPremium && $activeWorkspace->is_premium)
        ) {
            $activeWorkspace = Workspace::where('user_id', $user->id)
                ->where('is_premium', false)
                ->orderBy('id')
                ->first();

            if ($activeWorkspace) {
                session(['active_workspace_id' => $activeWorkspace->id]);
                $activeWorkspaceId = $activeWorkspace->id;
            } else {
                session()->forget('active_workspace_id');
                $activeWorkspaceId = null;
            }
        }

        $activeWorkspaceIds = $workspaces
            ->when($activeWorkspaceId, fn ($q) => $q->where('id', $activeWorkspaceId))
            ->pluck('id');

        $projectIds = Project::whereIn('workspace_id', $activeWorkspaceIds)
            ->pluck('id');

        $stats = Task::whereIn('project_id', $projectIds)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = \'todo\' THEN 1 ELSE 0 END) as todo,
                SUM(CASE WHEN status = \'doing\' THEN 1 ELSE 0 END) as doing,
                SUM(CASE WHEN status = \'done\' THEN 1 ELSE 0 END) as done
            ')
            ->first();

        $totalTask = $stats->total ?? 0;
        $todoTask = $stats->todo ?? 0;
        $doingTask = $stats->doing ?? 0;
        $doneTask = $stats->done ?? 0;

        $totalWorkspace = $workspaces->count();

        $totalProject = Project::whereIn('workspace_id', $activeWorkspaceIds)
            ->count();

        $activeProject = Project::whereIn('workspace_id', $activeWorkspaceIds)
            ->where('status', 'active')
            ->count();

        $archivedProject = Project::whereIn('workspace_id', $activeWorkspaceIds)
            ->where('status', 'archived')
            ->count();

        $recentProjects = Project::whereIn('workspace_id', $activeWorkspaceIds)
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'created_at']);

        $recentTasks = Task::whereIn('project_id', $projectIds)
            ->latest()
            ->take(5)
            ->get(['id', 'title', 'created_at']);

        $activities = $recentProjects->map(fn ($p) => [
                'type' => 'project',
                'title' => $p->name,
                'time' => $p->created_at,
            ])
            ->merge($recentTasks->map(fn ($t) => [
                'type' => 'task',
                'title' => $t->title,
                'time' => $t->created_at,
            ]))
            ->sortByDesc('time')
            ->take(8)
            ->values();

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