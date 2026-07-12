<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    /**
     * Display Calendar View.
     */
    public function index()
    {
        // Premium Only
        if (!Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with(
                    'error',
                    '🔒 Calendar View is available only for Premium users.'
                );

        }

        $workspaceId = session('active_workspace_id');

        if (!$workspaceId) {

            return redirect()
                ->route('workspaces.index')
                ->with(
                    'error',
                    'Pilih Workspace terlebih dahulu.'
                );

        }

        $tasks = Task::with([
                'project',
                'project.workspace'
            ])

            ->whereHas('project.workspace', function ($query) use ($workspaceId) {

                $query->where('user_id', Auth::id())
                      ->where('id', $workspaceId);

            })

            ->whereNotNull('deadline')
->whereDate('deadline', '>=', now())

            ->orderBy('deadline')

            ->get();

        return view('calendar.index', compact('tasks'));
    }
}