<?php

use App\Http\Controllers\admin\clients\AdminContollerClient;
use App\Http\Controllers\admin\managers\AdminContoller;
use App\Http\Controllers\admin\reception\AdminContollerReception;
use App\Http\Controllers\manager\Manager;
use App\Http\Controllers\manager\receptionists\ManagerReceptionistsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

// Admin
Route::prefix("admin/mangers")->middleware("auth")->group(function () {
    Route::get('/', [AdminContoller::class, 'index'])->name("admin.managers.index");
    Route::get('/create', [AdminContoller::class, 'create'])->name("admin.managers.create");
    Route::post('/create', [AdminContoller::class, 'store'])->name("admin.managers.store");
    Route::get('/{manager}/edit', [AdminContoller::class, 'edit'])->name("admin.managers.edit");
    Route::post('/{manager}/edit', [AdminContoller::class, 'update'])->name("admin.managers.update");
    Route::post('/{manager}', [AdminContoller::class, 'destory'])->name("admin.managers.destory");
    Route::get('/{manager}', [AdminContoller::class, 'show'])->name("admin.managers.show");
});

Route::prefix("admin/reception")->middleware("auth")->group(function () {
    Route::get('/', [AdminContollerReception::class, 'index'])->name("admin.reception.index");
    Route::get('/create', [AdminContollerReception::class, 'create'])->name("admin.reception.create");
    Route::post('/create', [AdminContollerReception::class, 'store'])->name("admin.reception.store");
    Route::get('/{reception}/edit', [AdminContollerReception::class, 'edit'])->name("admin.reception.edit");
    Route::post('/{reception}/edit', [AdminContollerReception::class, 'update'])->name("admin.reception.update");
    Route::post('/{reception}', [AdminContollerReception::class, 'destory'])->name("admin.reception.destory");
    Route::get('/{reception}', [AdminContollerReception::class, 'show'])->name("admin.reception.show");
});

Route::prefix("admin/client")->middleware("auth")->group(function () {
    Route::get('/', [AdminContollerClient::class, 'index'])->name("admin.clients.index");
    Route::get('/create', [AdminContollerClient::class, 'create'])->name("admin.clients.create");
    Route::post('/create', [AdminContollerClient::class, 'store'])->name("admin.clients.store");
    Route::get('/{client}/edit', [AdminContollerClient::class, 'edit'])->name("admin.clients.edit");
    Route::post('/{client}/edit', [AdminContollerClient::class, 'update'])->name("admin.clients.update");
    Route::post('/{client}', [AdminContollerClient::class, 'destory'])->name("admin.clients.destory");
    Route::get('/{client}', [AdminContollerClient::class, 'show'])->name("admin.clients.show");
});

// Manager
Route::prefix('manager/dashboard')->middleware('auth')->group(function () {
    Route::get('/', [Manager::class, 'index'])->name('manager.clients.index');
    Route::get('/create', [Manager::class, 'create'])->name('manager.clients.create');
    Route::post('/create', [Manager::class, 'store'])->name('manager.clients.store');
    Route::get('{client}/edit', [Manager::class, 'edit'])->name('manager.clients.edit');
    Route::post('{client}/edit', [Manager::class, 'update'])->name('manager.clients.update');
    Route::post('{client}', [Manager::class, 'destory'])->name('manager.clients.destory');
    Route::get('/{client}', [Manager::class, 'show'])->name('manager.clients.show');
});

// Manager receptionists
Route::prefix('manager/receptionists')->middleware('auth')->group(function () {
    Route::get('/', [ManagerReceptionistsController::class, 'index'])->name('manager.receptionists.index');
    Route::get('/create', [ManagerReceptionistsController::class, 'create'])->name('manager.receptionists.create');
    Route::post('/create', [ManagerReceptionistsController::class, 'store'])->name('manager.receptionists.store');
    Route::get('/{reception}/edit', [ManagerReceptionistsController::class, 'edit'])->name('manager.receptionists.edit');
    Route::post('/{reception}/edit', [ManagerReceptionistsController::class, 'update'])->name('manager.receptionists.update');
    Route::post('/{reception}', [ManagerReceptionistsController::class, 'destory'])->name('manager.receptionists.destory');
    Route::get('/{reception}', [ManagerReceptionistsController::class, 'show'])->name('manager.receptionists.show');
    Route::patch('/{reception}/toggle-ban', [ManagerReceptionistsController::class, 'toggleBan'])->name('manager.receptionists.toggle-ban');;
});
