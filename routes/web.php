<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/jobs', 'App\Http\Controllers\JobController@index')->name('jobs.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::post('/jobs/{id}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/my-applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/employer/dashboard', [App\Http\Controllers\EmployerController::class, 'dashboard'])->name('employer.dashboard');
    Route::get('/employer/jobs/{job}/applicants', [App\Http\Controllers\EmployerController::class, 'showApplicants'])->name('employer.applicants');
    Route::get('/employer/jobs/create', [App\Http\Controllers\EmployerController::class, 'createJob'])->name('employer.jobs.create');
    Route::post('/employer/jobs', [App\Http\Controllers\EmployerController::class, 'storeJob'])->name('employer.jobs.store');
    Route::patch('/employer/applications/{application}/status', [App\Http\Controllers\EmployerController::class, 'updateApplicationStatus'])->name('employer.applications.status');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/resume', [ProfileController::class, 'updateResume'])->name('profile.resume');
    Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
});

require __DIR__.'/auth.php';
