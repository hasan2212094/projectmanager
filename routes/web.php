<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersentasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PTController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserControllers;
use App\Http\Controllers\WorkorderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
 Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    Route::get('/pts', [PTController::class, 'index'])->name('pt.index');
    Route::get('/pts/create', [PTController::class, 'create'])->name('pt.create');
    Route::post('/pts', [PTController::class, 'store'])->name('pt.store');
    Route::get('/pts/{role}/edit', [PTController::class, 'edit'])->name('pt.edit');
    Route::put('/pts/{role}', [PTController::class, 'update'])->name('pt.update');
    Route::delete('/pts/{role}', [PTController::class, 'destroy'])->name('pt.destroy');

    Route::get('/user', [UserControllers::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserControllers::class, 'create'])->name('user.create');
    Route::post('/user', [UserControllers::class, 'store'])->name('user.store');
    Route::get('/user/{user}/edit', [UserControllers::class, 'edit'])->name('user.edit');
    Route::put('/user/{user}', [UserControllers::class, 'update'])->name('user.update');
    Route::delete('/user/{user}', [UserControllers::class, 'destroy'])->name('user.destroy');

    Route::get('/workorder', [WorkorderController::class, 'index'])->name('workorder.index');
    Route::get('/workorder/create', [WorkorderController::class, 'create'])->name('workorder.create');
    Route::post('/workorder', [WorkorderController::class, 'store'])->name('workorder.store');
    Route::get('/workorder/{workorder}/edit', [WorkorderController::class, 'edit'])->name('workorder.edit');
    Route::put('/workorder/{workorder}', [WorkorderController::class, 'update'])->name('workorder.update');
    Route::delete('/workorder/{workorder}', [WorkorderController::class, 'destroy'])->name('workorder.destroy');

    Route::get('/presentasi', [PersentasiController::class, 'index'])->name('presentasi.index');
    Route::get('/presentasi/create', [PersentasiController::class, 'create'])->name('presentasi.create');
    Route::post('/presentasi', [PersentasiController::class, 'store'])->name('presentasi.store');
    Route::get('/presentasi/{presentasi}/edit', [PersentasiController::class, 'edit'])->name('presentasi.edit');
    Route::put('/presentasi/{presentasi}', [PersentasiController::class, 'update'])->name('presentasi.update');
    Route::put('/presentasi/{presentasi}/progress',[PersentasiController::class, 'updateprogress'])->name('presentasi.updateprogress');
    Route::get('/presentasi/{presentasi}/progress',[PersentasiController::class, 'indexprogress'])->name('presentasi.indexprogress');
    
    Route::delete('/presentasi/{presentasi}', [PersentasiController::class, 'destroy'])->name('presentasi.destroy');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
   Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
    


});

require __DIR__.'/auth.php';
