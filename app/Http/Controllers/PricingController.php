<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PricingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display Pricing Page
     */
    public function index()
    {
        return view('pricing.index');
    }


    /**
     * Upgrade ke Premium
     */
    public function upgrade(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'is_premium' => true,
        ]);

        session([
            'premium_animation' => true,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', '🎉 Premium Plan Activated!');
    }


    /**
     * Kembali ke Basic
     */
    public function basic(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'is_premium' => false,
        ]);

        session()->forget('premium_animation');


        $workspace = Workspace::where('user_id', $user->id)
            ->where('is_premium', false)
            ->orderBy('id')
            ->first();

        if (!$workspace) {
            $workspace = Workspace::where('user_id', $user->id)
                ->orderBy('id')
                ->first();
        }


        if ($workspace) {
            session([
                'active_workspace_id' => $workspace->id,
            ]);
        } else {
            session()->forget('active_workspace_id');
        }


        return redirect()
            ->route('dashboard')
            ->with('success', 'Basic Plan Activated.');
    }
}