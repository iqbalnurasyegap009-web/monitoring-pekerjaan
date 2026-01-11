<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoutineTaskController;
use App\Http\Controllers\RoutineTaskCheckController;
use App\Http\Controllers\RekapTaskController;
use App\Http\Controllers\TaskLogController;
use App\Http\Controllers\RoutineTaskLogController;
use App\Http\Controllers\SocialAuthController;




/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login/google', [SocialAuthController::class, 'redirect'])
    ->name('social.google.redirect');

Route::get('/login/google/callback', [SocialAuthController::class, 'callback'])
    ->name('social.google.callback');
    
/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/push-tokens', [\App\Http\Controllers\PushTokenController::class, 'store'])
    ->name('push-tokens.store');

Route::delete('/push-tokens', [\App\Http\Controllers\PushTokenController::class, 'destroy'])
    ->name('push-tokens.destroy');

    /*
    |--------------------------------------------------------------------------
    | Task Tambahan (Admin Monitoring + Karyawan)
    |--------------------------------------------------------------------------
    */

    // Semua role
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');

    // KARYAWAN ONLY (divalidasi di controller)
    
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/progress', [TaskController::class, 'updateProgress'])
        ->name('tasks.progress');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy');
        /*
    |--------------------------------------------------------------------------
    | Task Rutin - ADMIN ONLY
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->group(function () {
        Route::resource('routine-tasks', RoutineTaskController::class);
    });

        Route::middleware('admin')->group(function () {
        Route::get('/rekap-tasks', [RekapTaskController::class, 'index'])
            ->name('rekap-tasks.index');

        Route::get('/rekap-tasks/export/excel', [RekapTaskController::class, 'exportExcel'])
        ->name('rekap-tasks.export.excel');

        Route::get('/rekap-tasks/export/pdf', [RekapTaskController::class, 'exportPdf'])
        ->name('rekap-tasks.export.pdf');

        Route::patch(
    '/routine-task-logs/{log}/admin-note',
    [RoutineTaskLogController::class, 'updateAdminNote']
)->name('routine-task-logs.admin-note');

    Route::patch(
        '/task-logs/{log}/admin-note',
        [TaskLogController::class, 'updateAdminNote']
    )->name('task-logs.admin-note');
    });

    Route::post('/notifications/read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.read');


    /*
    |--------------------------------------------------------------------------
    | Task Rutin Checklist - KARYAWAN
    |--------------------------------------------------------------------------
    */
    Route::post('/routine-tasks/{routineTask}/check',
        [RoutineTaskCheckController::class, 'toggle']
    )->name('routine-tasks.check');
});

require __DIR__ . '/auth.php';
