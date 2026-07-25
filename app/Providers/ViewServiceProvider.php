<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Workspace;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.navbar', function ($view) {
            if (!Auth::check()) {
                $view->with('navbarWorkspaces', collect());
                return;
            }

            $workspaces = Workspace::where('user_id', Auth::id())
                ->orderBy('name')
                ->get(['id', 'name', 'is_premium']);

            $activeWorkspace = session('active_workspace_id');

            $view->with([
                'navbarWorkspaces' => $workspaces,
                'activeWorkspace' => $activeWorkspace,
            ]);
        });
    }
}
