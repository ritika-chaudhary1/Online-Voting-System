<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\VoterController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\Admin\VoteController as AdminVoteController;






Route::get('/', function () {
    return view('welcome');
});

Route::get('/redirect-dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('userdashboard');
    }
})->middleware('auth')->name('redirect.dashboard');

//  User Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('users.dashboard');
    })->name('userdashboard');

    Route::get('/vote', [VoteController::class, 'index'])->name('vote');
    Route::post('/vote', [VoteController::class, 'store'])->name('vote.submit');
    Route::get('/result', [VoteController::class, 'userResult'])->name('users.result');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('voters', VoterController::class);
    Route::resource('positions', PositionController::class);
    Route::resource('candidates', CandidateController::class);
    Route::resource('votes', AdminVoteController::class);

    Route::get('/votes', [AdminVoteController::class, 'index'])->name('votes.index');
    Route::get('/votes/result', [AdminVoteController::class, 'result'])->name('votes.result');
    Route::get('/votes/{voter_id}', [AdminVoteController::class, 'show'])->name('votes.show');




   
   });

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
