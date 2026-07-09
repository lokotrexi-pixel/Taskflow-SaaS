<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ExportController extends Controller
{
    public function workspace()
    {
        // Hanya Premium yang boleh export
        if (!Auth::user()->is_premium) {
            return redirect()
                ->route('pricing.index')
                ->with('error', 'Export PDF is a Premium feature.');
        }

        // Ambil semua workspace milik user beserta project dan task
        $workspaces = Workspace::with(['projects.tasks'])
            ->where('user_id', Auth::id())
            ->get();

        // Generate PDF
        $pdf = Pdf::loadView('exports.workspace', [
            'workspaces' => $workspaces,
            'user' => Auth::user(),
        ]);

        return $pdf->download('workspace-report.pdf');
    }
}