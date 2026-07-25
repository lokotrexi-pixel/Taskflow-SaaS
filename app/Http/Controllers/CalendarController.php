<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display Calendar View.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user->is_premium) {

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

            ->paginate(50);

        return view('calendar.index', compact('tasks'));
    }
}