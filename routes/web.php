<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

Route::get('/me', function () {
    $user = Auth::user();

    return [
        'id' => $user->id,
        'name' => $user->name,

        // ✅ role NAME (string)
        'role' => $user->role,

        // ✅ permissions array
        'permissions' => $user->permissions()->pluck('name'),
    ];
})->middleware('auth');




Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', fn() => view('application'))->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
// Route::middleware(['auth', 'can:employee.index'])->get('/employees', [EmployeeController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('application'))->name('dashboard');

    // Employee Routes - using standard REST names
    Route::middleware(['can:employee.index'])->get('/employees', [EmployeeController::class, 'index']);
    Route::middleware(['can:employee.view'])->get('/employees/show/{id}', [EmployeeController::class, 'show']);
    Route::middleware(['can:employee.create'])->post('/employees/create', [EmployeeController::class, 'store']);
    Route::middleware(['can:employee.update'])->put('/employees/update/{id}', [EmployeeController::class, 'update']);
    Route::middleware(['can:employee.delete'])->delete('/employees/delete/{id}', [EmployeeController::class, 'destroy']);


    // Role Master Routes
    Route::middleware(['can:role.index'])->get('/roles', [RoleController::class, 'index']);
    Route::middleware(['can:role.view'])->get('/roles/show/{id}', [RoleController::class, 'show']);
    Route::middleware(['can:role.create'])->post('/roles/create', [RoleController::class, 'store']);
    Route::middleware(['can:role.update'])->put('/roles/update/{id}', [RoleController::class, 'update']);
    Route::middleware(['can:role.delete'])->delete('/roles/delete/{id}', [RoleController::class, 'destroy']);
});

// Catch-all route for Vue Router - MUST be last
Route::get('{any?}', function () {
    return view('application');
})->where('any', '.*');
