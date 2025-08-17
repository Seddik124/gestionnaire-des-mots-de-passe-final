<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountRequestController;
use App\Http\Controllers\Admin\AccountRequestController as AdminAccountRequestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PasswordShareController;

// Page d'accueil avec login et création de compte
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Routes pour la demande de compte
Route::get('/demande-compte', [AccountRequestController::class, 'create'])->name('account-request.create');
Route::post('/demande-compte', [AccountRequestController::class, 'store'])->name('account-request.store');

// Routes admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('account-requests', [AdminAccountRequestController::class, 'index'])->name('account_requests.index');
    Route::get('account-requests/{id}/valider', [AdminAccountRequestController::class, 'valider'])->name('account_requests.valider');
    Route::get('account-requests/{id}/refuser', [AdminAccountRequestController::class, 'refuser'])->name('account_requests.refuser');
    
    // Dashboard admin
    Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('users', [App\Http\Controllers\Admin\DashboardController::class, 'users'])->name('users.index');
    Route::post('users/{id}/reset-password', [App\Http\Controllers\Admin\DashboardController::class, 'resetPassword'])->name('users.reset_password');
    Route::post('users/{id}/toggle-status', [App\Http\Controllers\Admin\DashboardController::class, 'toggleUserStatus'])->name('users.toggle_status');
    Route::get('users/{id}/logs', [App\Http\Controllers\Admin\DashboardController::class, 'userLogs'])->name('users.logs');
    Route::get('profile', [App\Http\Controllers\Admin\DashboardController::class, 'profile'])->name('profile');
    Route::patch('profile', [App\Http\Controllers\Admin\DashboardController::class, 'updateProfile'])->name('profile.update');
});

// Routes d'authentification
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.custom');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes 2FA
Route::get('/2fa', [AuthController::class, 'show2FA'])->name('2fa.show');
Route::post('/2fa/verify', [AuthController::class, 'verify2FA'])->name('2fa.verify');

// Routes protégées par auth

    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');
    
    // Routes 2FA (configuration)
    Route::get('/2fa/setup', [AuthController::class, 'setup2FA'])->name('2fa.setup');
    Route::post('/2fa/enable', [AuthController::class, 'enable2FA'])->name('2fa.enable');
    Route::post('/2fa/disable', [AuthController::class, 'disable2FA'])->name('2fa.disable');


Route::get('/test-qr', [AccountRequestController::class, 'testQr']);

// Routes pour le profil
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes pour les applications
Route::middleware(['auth'])->group(function () {
    Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{id}/edit', [ApplicationController::class, 'edit'])->name('applications.edit');
    Route::patch('/applications/{id}', [ApplicationController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{id}', [ApplicationController::class, 'destroy'])->name('applications.destroy');
});

// Routes pour le partage de mots de passe

    Route::get('/applications/{id}/share', [PasswordShareController::class, 'showShareForm'])->name('password_shares.share_form');
    Route::post('/applications/{id}/share', [PasswordShareController::class, 'share'])->name('password_shares.share');
    Route::get('/shared-with-me', [PasswordShareController::class, 'sharedWithMe'])->name('password_shares.shared_with_me');
    Route::get('/my-shares', [PasswordShareController::class, 'myShares'])->name('password_shares.my_shares');
    Route::delete('/shares/{id}/revoke', [PasswordShareController::class, 'revoke'])->name('password_shares.revoke');




