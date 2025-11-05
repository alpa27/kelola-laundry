<?php

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Admin\OutletController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// middleware

// Hanya Admin
Route::middleware(['role:admin', 'track.login'])->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // CRUD Outlet
    Route::resource('admin/outlets', OutletController::class)->names([
        'index' => 'admin.outlets.index',
        'create' => 'admin.outlets.create',
        'store' => 'admin.outlets.store',
        'show' => 'admin.outlets.show',
        'edit' => 'admin.outlets.edit',
        'update' => 'admin.outlets.update',
        'destroy' => 'admin.outlets.destroy',
    ]);
    
    // CRUD Paket
    Route::resource('admin/pakets', PaketController::class)->names([
        'index' => 'admin.pakets.index',
        'create' => 'admin.pakets.create',
        'store' => 'admin.pakets.store',
        'show' => 'admin.pakets.show',
        'edit' => 'admin.pakets.edit',
        'update' => 'admin.pakets.update',
        'destroy' => 'admin.pakets.destroy',
    ]);
    
    // CRUD User
    Route::resource('admin/users', UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'show' => 'admin.users.show',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);
});

// Admin dan Kasir
Route::middleware(['role:admin,kasir', 'track.login'])->group(function () {
    // CRUD Member
    Route::resource('members', MemberController::class);
    
    // CRUD Transaksi
    Route::resource('transaksi', TransaksiController::class);
    Route::get('transaksi/{transaksi}/struk', [TransaksiController::class, 'generateStruk'])->name('transaksi.struk');
});

// Admin, Kasir, dan Owner (untuk reports)
Route::middleware(['role:admin,kasir,owner', 'track.login'])->group(function () {
    // Reports - semua role bisa akses
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    
    // Activity Logs - semua role bisa akses
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('activity-logs/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-logs.show');
});

// Hanya Kasir
Route::middleware(['role:kasir', 'track.login'])->group(function () {
    Route::get('/kasir', [KasirDashboardController::class, 'index'])->name('kasir.dashboard');
});

// Hanya Owner
Route::middleware(['role:owner', 'track.login'])->group(function () {
    Route::get('/owner', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');
});

