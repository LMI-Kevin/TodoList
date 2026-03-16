<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Todos\Authentication;
use App\Http\Controllers\Todos\UserController;
use App\Http\Controllers\Todos\AdminController;

Route::middleware('guest')->group(function() {
    Route::get('/login', [Authentication::class, 'index'])->name('login');
    Route::post('/login_user', [Authentication::class, 'login'])->name('login_user');
}); 

Route::middleware('auth')->group(function() {
    Route::get('/logout', [Authentication::class, 'logout'])->name('logout');
    Route::get('/', [UserController::class, 'index'])->name('dashboard');

    Route::get('/', [AdminController::class, 'index'])->name('admin_dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('admin_users');
    Route::get('/users_add', [AdminController::class, 'users_add'])->name('users_add');
    Route::get('/users_store', [AdminController::class, 'users_store'])->name('users_store');

    Route::get('/departments', [AdminController::class, 'departments'])->name('admin_departments');
    Route::get('/departments_add', [AdminController::class, 'departments_add'])->name('departments_add');
    Route::post('/departments_store', [AdminController::class, 'departments_store'])->name('departments_store');
    
    Route::get('/tasks', [AdminController::class, 'tasks'])->name('admin_tasks');
});