<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\HackathonsController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\JuryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Auth::routes(['reset' => false]);
Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout.get');

Route::get('/home', [HomeController::class, 'dashboard'])->name('home.dashboard');

// ---------- Публичные ----------
Route::get('/hackathons', [HackathonsController::class, 'index'])->name('hackathons.index');
Route::get('/hackathons/{hackathon}', [HackathonsController::class, 'show'])->name('hackathons.show');
Route::get('/hackathons/{hackathon}/leaderboard', [HackathonsController::class, 'leaderboard'])->name('hackathons.leaderboard');
Route::get('/activity', [ActivityController::class, 'index'])->name('activity');

// ---------- Участник ----------
Route::middleware(['auth', 'role:participant'])->prefix('team')->name('team.')->group(function () {
    Route::get('/', [TeamController::class, 'index'])->name('index');
    Route::post('/create', [TeamController::class, 'store'])->name('store');
    Route::post('/join', [TeamController::class, 'join'])->name('join');
    Route::post('/kick/{user}', [TeamController::class, 'kick'])->name('kick');
});

Route::middleware(['auth', 'role:participant'])->prefix('hackathons/{hackathon}')->name('hackathon.')->group(function () {
    Route::get('/workspace', [HackathonsController::class, 'workspace'])->name('workspace');
    Route::post('/submit', [HackathonsController::class, 'submit'])->name('submit');
});

// ---------- Жюри ----------
Route::middleware(['auth', 'role:jury'])->prefix('jury')->name('jury.')->group(function () {
    Route::get('/', [JuryController::class, 'index'])->name('index');
    Route::get('/submissions/{hackathon}', [JuryController::class, 'submissions'])->name('submissions');
    Route::get('/evaluate/{submission}', [JuryController::class, 'evaluate'])->name('evaluate');
    Route::get('/submission/{submission}/archive', [JuryController::class, 'downloadArchive'])->name('archive');
    Route::post('/evaluate/{submission}', [JuryController::class, 'storeScore'])->name('evaluate.store');
    Route::post('/hackathons/{hackathon}/status', [HackathonsController::class, 'adminChangeStatus'])->name('hackathons.status');
});

// ---------- Админ ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/hackathons', [HackathonsController::class, 'adminIndex'])->name('hackathons');
    Route::post('/hackathons', [HackathonsController::class, 'adminStore'])->name('hackathons.store');
    Route::get('/hackathons/create', [HackathonsController::class, 'adminCreate'])->name('hackathons.create');
    Route::get('/hackathons/{hackathon}/edit', [HackathonsController::class, 'adminEdit'])->name('hackathons.edit');
    Route::post('/hackathons/{hackathon}', [HackathonsController::class, 'adminUpdate'])->name('hackathons.update');
    Route::post('/hackathons/{hackathon}/status', [HackathonsController::class, 'adminChangeStatus'])->name('hackathons.status');
    Route::post('/hackathons/{hackathon}/launch', [HackathonsController::class, 'adminLaunch'])->name('hackathons.launch');
    Route::get('/teams', [HackathonsController::class, 'adminTeams'])->name('teams');
    Route::post('/teams/{team}/disqualify', [HackathonsController::class, 'adminDisqualify'])->name('teams.disqualify');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::post('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::get('/hackathons/{hackathon}/export', [HackathonsController::class, 'adminExport'])->name('hackathons.export');
});

// ---------- Профиль ----------
Route::middleware(['auth'])->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::post('/', [ProfileController::class, 'update'])->name('update');
});
