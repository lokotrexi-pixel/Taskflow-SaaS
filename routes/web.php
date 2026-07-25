<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WorkspaceSwitchController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\CalendarController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('landing');
})->name('landing');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (SAAS CORE)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | WORKSPACE
    |--------------------------------------------------------------------------
    */

    Route::resource('workspaces', WorkspaceController::class);


    /*
    |--------------------------------------------------------------------------
    | WORKSPACE SWITCH (🔥 PENTING SAAS)
    |--------------------------------------------------------------------------
    */

    Route::post('/workspace/switch', [WorkspaceSwitchController::class, 'switch'])
        ->name('workspace.switch');


    /*
    |--------------------------------------------------------------------------
    | PROJECT
    |--------------------------------------------------------------------------
    */

    Route::resource('projects', ProjectController::class);


    /*
    |--------------------------------------------------------------------------
    | TASK
    |--------------------------------------------------------------------------
    */

    Route::resource('tasks', TaskController::class);


    /*
|--------------------------------------------------------------------------
| CALENDAR
|--------------------------------------------------------------------------
*/

Route::get('/calendar', [CalendarController::class, 'index'])
    ->name('calendar.index');

    /*
    |--------------------------------------------------------------------------
    | PRICING / PREMIUM DEMO
    |--------------------------------------------------------------------------
    */

    Route::get('/pricing', [PricingController::class, 'index'])
        ->name('pricing.index');

    Route::post('/pricing/upgrade', [PricingController::class, 'upgrade'])
        ->name('pricing.upgrade');

    Route::post('/pricing/basic', [PricingController::class, 'basic'])
        ->name('pricing.basic');


        /*
|--------------------------------------------------------------------------
| EXPORT PDF
|--------------------------------------------------------------------------
*/

Route::get('/export/workspace', [ExportController::class, 'workspace'])
    ->name('export.workspace');
    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});