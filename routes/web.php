<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\IssueController;
use Illuminate\Support\Facades\Route;
use App\Models\Project;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    $totalProjects = Project::count();
    $pendingProjects = Project::where('status','Pending')->count();
    $ongoingProjects = Project::where('status','Ongoing')->count();
    $completedProjects = Project::where('status','Completed')->count();

    return view('dashboard', compact(
        'totalProjects',
        'pendingProjects',
        'ongoingProjects',
        'completedProjects'
    ));
})->middleware(['auth'])->name('dashboard');


// Authenticated routes
Route::middleware(['auth'])->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Project routes
    Route::resource('projects', ProjectController::class);

    // Task routes
    Route::resource('tasks', TaskController::class);

    // Issue routes
    Route::resource('issues', IssueController::class);

    // Update Issue Status
    Route::get('/issues/{id}/status/{status}', [IssueController::class, 'updateStatus'])
        ->name('issues.status');

});

require __DIR__.'/auth.php';