<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Workspace;

class WorkspaceSwitchController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'workspace_id' => 'required|exists:workspaces,id'
        ]);


        $workspace = Workspace::where('id', $request->workspace_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();



        // Premium workspace terkunci untuk Basic user
        if ($workspace->is_premium && !Auth::user()->is_premium) {

    return redirect()
        ->route('pricing.index')
        ->with('error', '🔒 This workspace requires Premium access.');

}



        session([
            'active_workspace_id' => $workspace->id
        ]);



        return redirect()
            ->route('dashboard')
            ->with('success', 'Workspace switched successfully.');
    }
}