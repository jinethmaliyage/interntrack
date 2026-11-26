<?php

use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\ProfileController;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $applications = JobApplication::where('user_id', auth()->id())->get();

    $counts = [
        'applied' => $applications->where('status', 'applied')->count(),
        'interview' => $applications->where('status', 'interview')->count(),
        'offer' => $applications->where('status', 'offer')->count(),
        'rejected' => $applications->where('status', 'rejected')->count(),
    ];

    $upcoming = $applications
        ->filter(fn ($a) => $a->interview_date && $a->interview_date->gte(today()))
        ->sortBy('interview_date')
        ->take(5);

    $followUps = $applications
        ->filter(fn ($a) => $a->follow_up_date
            && in_array($a->status, ['applied', 'interview'])
            && $a->follow_up_date->lte(today()->addDays(7)))
        ->sortBy('follow_up_date')
        ->take(5);

    return view('dashboard', [
        'total' => $applications->count(),
        'counts' => $counts,
        'upcoming' => $upcoming,
        'followUps' => $followUps,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('applications/{application}/status', [JobApplicationController::class, 'updateStatus'])
        ->name('applications.status');

    Route::resource('applications', JobApplicationController::class)
        ->except(['show']);
});

require __DIR__.'/auth.php';