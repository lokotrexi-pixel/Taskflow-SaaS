<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ExportController extends Controller
{
    public function workspace()
    {
        $user = Auth::user();

        if (!$user->is_premium) {
            return redirect()
                ->route('pricing.index')
                ->with('error', 'Export PDF is a Premium feature.');
        }

        $workspaces = Workspace::where('user_id', $user->id)
            ->with(['projects:id,workspace_id,name,status', 'projects.tasks:id,project_id,title,status'])
            ->orderBy('name')
            ->limit(200)
            ->get(['id', 'user_id', 'name', 'is_premium']);

        $pdf = Pdf::loadView('exports.workspace', [
            'workspaces' => $workspaces,
            'user' => $user,
        ]);

        return $pdf->download('workspace-report.pdf');
    }
}