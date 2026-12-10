<?php

use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ElectionController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\VoterController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\VoterLoginController;
use App\Http\Controllers\Voter\BallotController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest:web')->group(function () {
    Route::get('/admin/login', [AdminLoginController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'store'])->middleware('throttle:10,1');
});
Route::post('/admin/logout', [AdminLoginController::class, 'destroy'])->name('admin.logout');

Route::middleware('guest:voter')->group(function () {
    Route::get('/login/voter', [VoterLoginController::class, 'create'])->name('voter.login');
    Route::post('/login/voter', [VoterLoginController::class, 'store'])->middleware('throttle:10,1');
});
Route::post('/logout/voter', [VoterLoginController::class, 'destroy'])->name('voter.logout');

/*
|--------------------------------------------------------------------------
| Admin area
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('elections', ElectionController::class)->except('show');
    Route::patch('/elections/{election}/toggle', [ElectionController::class, 'toggle'])->name('elections.toggle');
    Route::get('/elections/{election}/tally', [ElectionController::class, 'tally'])->name('elections.tally');

    Route::post('/elections/{election}/positions', [PositionController::class, 'store'])->name('positions.store');
    Route::put('/positions/{position}', [PositionController::class, 'update'])->name('positions.update');
    Route::delete('/positions/{position}', [PositionController::class, 'destroy'])->name('positions.destroy');

    Route::get('/elections/{election}/candidates/create', [CandidateController::class, 'create'])->name('candidates.create');
    Route::post('/elections/{election}/candidates', [CandidateController::class, 'store'])->name('candidates.store');
    Route::get('/candidates/{candidate}/edit', [CandidateController::class, 'edit'])->name('candidates.edit');
    Route::put('/candidates/{candidate}', [CandidateController::class, 'update'])->name('candidates.update');
    Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('candidates.destroy');

    Route::get('/voters', [VoterController::class, 'index'])->name('voters.index');
    Route::get('/voters/print', [VoterController::class, 'print'])->name('voters.print');
    Route::post('/voters', [VoterController::class, 'store'])->name('voters.store');
    Route::delete('/voters/{voter}', [VoterController::class, 'destroy'])->name('voters.destroy');
});

/*
|--------------------------------------------------------------------------
| Voter portal
|--------------------------------------------------------------------------
*/
Route::prefix('vote')->name('voter.')->middleware('auth:voter')->group(function () {
    Route::redirect('/', '/vote/elections');
    Route::get('/elections', [BallotController::class, 'index'])->name('elections.index');
    Route::get('/elections/{election}', [BallotController::class, 'show'])->name('elections.show');
    Route::post('/elections/{election}', [BallotController::class, 'store'])->name('elections.vote');
    Route::get('/elections/{election}/confirmation', [BallotController::class, 'confirmation'])->name('elections.confirmation');
});
