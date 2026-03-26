<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\GroupController;
use App\Http\Controllers\Web\ExpenseController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\SettlementController;
use App\Http\Controllers\Web\BalanceController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\ActivityController;
use App\Http\Controllers\Web\ProfileController;

// Auth routes (login, register)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');

    // Groups
    Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
    Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{id}', [GroupController::class, 'show'])->name('groups.show');
    Route::post('/groups/{id}/members', [GroupController::class, 'addMember'])->name('groups.addMember');
    Route::get('/groups/{id}/inactive-members', [GroupController::class, 'inactiveMembers'])->name('groups.inactiveMembers');

    // Expenses - specific routes before parameterized ones
    Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::get('/groups/{groupId}/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::get('/groups/{groupId}/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::patch('/expenses/{id}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // Settlements
    Route::get('/groups/{groupId}/settlements', [SettlementController::class, 'index'])->name('settlements.index');
    Route::get('/groups/{groupId}/settlements/create', [SettlementController::class, 'create'])->name('settlements.create');
    Route::post('/settlements', [SettlementController::class, 'store'])->name('settlements.store');

    // Balances
    Route::get('/groups/{groupId}/balances', [BalanceController::class, 'show'])->name('balances.show');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

    // Activity Log
    Route::get('/groups/{groupId}/activity', [ActivityController::class, 'index'])->name('activity.index');
});

Route::get('/', function () {
    return view('welcome');
})->name('welcome');
