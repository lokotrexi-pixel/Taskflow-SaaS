<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkspaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Workspace::where('user_id', Auth::id());


    if ($request->filled('search')) {

        $query->where('name', 'like', '%' . $request->search . '%');

    }


    $workspaces = $query
        ->latest()
        ->paginate(10);


    return view('workspaces.index', compact('workspaces'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        /** @var User $user */
        $user = Auth::user();


        $basicWorkspaceCount = $user->workspaces()
    ->where('is_premium', false)
    ->count();



        // Basic Plan maksimal 1 workspace
        // Premium unlimited

        if (!Auth::user()->is_premium && $basicWorkspaceCount >= 1) {

    return redirect()
        ->route('pricing.index')
        ->with('error', 'You have reached the Basic plan limit. Upgrade to Premium to create more workspaces.');

}



        return view('workspaces.create');
    }




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    /** @var User $user */
    $user = Auth::user();

    $basicWorkspaceCount = $user->workspaces()
        ->where('is_premium', false)
        ->count();

    // Basic Plan maksimal 1 workspace
    if (!Auth::user()->is_premium && $basicWorkspaceCount >= 1) {

        return redirect()
            ->route('pricing.index')
            ->with('error', 'You have reached the Basic plan limit. Upgrade to Premium to create more workspaces.');

    }

    $request->validate([

        'name' => 'required|max:255',
        'description' => 'nullable',

    ]);

    $workspace = Workspace::create([

        'user_id' => Auth::id(),
        'name' => $request->name,
        'description' => $request->description,

        // Workspace mengikuti paket user saat dibuat
        'is_premium' => Auth::user()->is_premium,

    ]);

    session([
        'active_workspace_id' => $workspace->id
    ]);

    return redirect()
        ->route('workspaces.index')
            ->with('success', 'Workspace added successfully.');
}




    /**
     * Display the specified resource.
     */
    public function show(Workspace $workspace)
    {
        abort_if($workspace->user_id != Auth::id(), 403);



        // Workspace Premium terkunci jika Basic

        if ($workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 This workspace requires Premium access.');

        }



        $workspace->load('projects');



        return view('workspaces.show', compact('workspace'));
    }





    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Workspace $workspace)
    {
        abort_if($workspace->user_id != Auth::id(), 403);



        if ($workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 Upgrade to Premium to edit this workspace.');

        }



        return view('workspaces.edit', compact('workspace'));
    }





    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Workspace $workspace)
    {
        abort_if($workspace->user_id != Auth::id(), 403);



        if ($workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 Upgrade to Premium to update this workspace.');

        }



        $request->validate([

            'name' => 'required|max:255',

            'description' => 'nullable',

        ]);



        $workspace->update([

            'name' => $request->name,

            'description' => $request->description,

        ]);



        return redirect()
            ->route('workspaces.index')
            ->with('success', 'Workspace updated successfully.');
    }





    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Workspace $workspace)
    {
        abort_if($workspace->user_id != Auth::id(), 403);



        if ($workspace->is_premium && !Auth::user()->is_premium) {

            return redirect()
                ->route('pricing.index')
                ->with('error', '🔒 Upgrade to Premium to delete this workspace.');

        }



        $isActive = session('active_workspace_id') == $workspace->id;



        $workspace->delete();



        if ($isActive) {
        

            $nextWorkspace = Workspace::where('user_id', Auth::id())
    ->where('is_premium', false)
    ->orderBy('id')
    ->first();

if (!$nextWorkspace) {
    $nextWorkspace = Workspace::where('user_id', Auth::id())
        ->orderBy('id')
        ->first();
}

if ($nextWorkspace) {

    session([
        'active_workspace_id' => $nextWorkspace->id
    ]);

} else {

    session()->forget('active_workspace_id');
    }
}

        return redirect()
            ->route('workspaces.index')
            ->with('success', 'Workspace deleted successfully.');
    }
}