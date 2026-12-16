<?php

use App\Http\Controllers\admin\clients\AdminContollerClient;
use App\Http\Controllers\admin\managers\AdminContoller;
use App\Http\Controllers\admin\reception\AdminContollerReception;
use App\Http\Controllers\client\ClientsController;
use App\Http\Controllers\manager\floors\ManagerFloorsController;
use App\Http\Controllers\manager\Manager;
use App\Http\Controllers\manager\receptionists\ManagerReceptionistsController;
use App\Http\Controllers\manager\rooms\ManagerRoomsController;
use App\Http\Controllers\receptionist\ReceptionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home');
})->middleware('auth');

Auth::routes();
// Admin
Route::prefix("admin/mangers")->middleware(["auth", "role:admin"])->group(function () {
    Route::get('/', [AdminContoller::class, 'index'])->name("admin.managers.index");
    Route::get('/create', [AdminContoller::class, 'create'])->name("admin.managers.create");
    Route::post('/create', [AdminContoller::class, 'store'])->name("admin.managers.store");
    Route::get('/{manager}/edit', [AdminContoller::class, 'edit'])->name("admin.managers.edit");
    Route::post('/{manager}/edit', [AdminContoller::class, 'update'])->name("admin.managers.update");
    Route::post('/{manager}', [AdminContoller::class, 'destory'])->name("admin.managers.destory");
    Route::get('/{manager}', [AdminContoller::class, 'show'])->name("admin.managers.show");
});

Route::prefix("admin/reception")->middleware(["auth", "role:admin"])->group(function () {
    Route::get('/', [AdminContollerReception::class, 'index'])->name("admin.reception.index");
    Route::get('/create', [AdminContollerReception::class, 'create'])->name("admin.reception.create");
    Route::post('/create', [AdminContollerReception::class, 'store'])->name("admin.reception.store");
    Route::get('/{reception}/edit', [AdminContollerReception::class, 'edit'])->name("admin.reception.edit");
    Route::post('/{reception}/edit', [AdminContollerReception::class, 'update'])->name("admin.reception.update");
    Route::post('/{reception}', [AdminContollerReception::class, 'destory'])->name("admin.reception.destory");
    Route::get('/{reception}', [AdminContollerReception::class, 'show'])->name("admin.reception.show");
});

Route::prefix("admin/client")->middleware(["auth", "role:admin"])->group(function () {
    Route::get('/', [AdminContollerClient::class, 'index'])->name("admin.clients.index");
    Route::get('/create', [AdminContollerClient::class, 'create'])->name("admin.clients.create");
    Route::post('/create', [AdminContollerClient::class, 'store'])->name("admin.clients.store");
    Route::get('/{client}/edit', [AdminContollerClient::class, 'edit'])->name("admin.clients.edit");
    Route::post('/{client}/edit', [AdminContollerClient::class, 'update'])->name("admin.clients.update");
    Route::post('/{client}', [AdminContollerClient::class, 'destory'])->name("admin.clients.destory");
    Route::get('/{client}', [AdminContollerClient::class, 'show'])->name("admin.clients.show");
});

// Manager
Route::prefix('manager/dashboard')->middleware(['auth', 'role:admin,manager'])->group(function () {
    Route::get('/', [Manager::class, 'index'])->name('manager.clients.index');
    Route::get('/create', [Manager::class, 'create'])->name('manager.clients.create');
    Route::post('/create', [Manager::class, 'store'])->name('manager.clients.store');
    Route::get('{client}/edit', [Manager::class, 'edit'])->name('manager.clients.edit');
    Route::post('{client}/edit', [Manager::class, 'update'])->name('manager.clients.update');
    Route::post('{client}', [Manager::class, 'destory'])->name('manager.clients.destory');
    Route::get('/{client}', [Manager::class, 'show'])->name('manager.clients.show');
});

// Manager receptionists
Route::prefix('manager/receptionists')->middleware(['auth', 'role:admin,manager'])->group(function () {
    Route::get('/', [ManagerReceptionistsController::class, 'index'])->name('manager.receptionists.index');
    Route::get('/create', [ManagerReceptionistsController::class, 'create'])->name('manager.receptionists.create');
    Route::post('/create', [ManagerReceptionistsController::class, 'store'])->name('manager.receptionists.store');
    Route::get('/{reception}/edit', [ManagerReceptionistsController::class, 'edit'])->name('manager.receptionists.edit');
    Route::post('/{reception}/edit', [ManagerReceptionistsController::class, 'update'])->name('manager.receptionists.update');
    Route::post('/{reception}', [ManagerReceptionistsController::class, 'destory'])->name('manager.receptionists.destory');
    Route::get('/{reception}', [ManagerReceptionistsController::class, 'show'])->name('manager.receptionists.show');
    Route::patch('/{reception}/toggle-ban', [ManagerReceptionistsController::class, 'toggleBan'])->name('manager.receptionists.toggle-ban');;
});

// Manager Floors
Route::prefix('manager/floors')->middleware(['auth', 'role:admin,manager'])->group(function () {
    Route::get('/', [ManagerFloorsController::class, 'index'])->name('manager.floors.index');
    Route::get('/create', [ManagerFloorsController::class, 'create'])->name('manager.floors.create');
    Route::post('/create', [ManagerFloorsController::class, 'store'])->name('manager.floors.store');
    Route::get('/{floor}', [ManagerFloorsController::class, 'show'])->name('manager.floors.show');
    Route::get('/{floor}/edit', [ManagerFloorsController::class, 'edit'])->name('manager.floors.edit');
    Route::post('/{floor}/edit', [ManagerFloorsController::class, 'update'])->name('manager.floors.update');
    Route::post('/{floor}', [ManagerFloorsController::class, 'destroy'])->name('manager.floors.destroy');
});

// Manager Rooms
Route::prefix('manager/rooms')->middleware(['auth', 'role:admin,manager'])->group(function () {
    Route::get('/', [ManagerRoomsController::class, 'index'])->name('manager.rooms.index');
    Route::get('/create', [ManagerRoomsController::class, 'create'])->name('manager.rooms.create');
    Route::post('/create', [ManagerRoomsController::class, 'store'])->name('manager.rooms.store');
    Route::get('/{room}', [ManagerRoomsController::class, 'show'])->name('manager.rooms.show');
    Route::get('/{room}/edit', [ManagerRoomsController::class, 'edit'])->name('manager.rooms.edit');
    Route::post('/{room}/edit', [ManagerRoomsController::class, 'update'])->name('manager.rooms.update');
    Route::post('/{room}', [ManagerRoomsController::class, 'destroy'])->name('manager.rooms.destroy');
});

// Clients
Route::prefix('client/reservations')->middleware(['auth', 'role:user'])->group(function () {
    Route::get('/', [ClientsController::class, 'index'])->name('client.index');
    Route::get('/success', [ClientsController::class, 'success'])->name('client.reservations.success'); // stripe
    Route::get('/{room}', [ClientsController::class, 'show'])->name('client.show');
    Route::post('/{room}', [ClientsController::class, 'store'])->name('client.store');
});

Route::get('/my-reservations', [ClientsController::class, 'my_reservations'])
    ->name('client.my-reservations')->middleware(['auth', 'role:user']);

// reception 
Route::prefix('reception/dashboard')->middleware(['auth', 'role:admin,reception'])->group(function () {
    Route::get("/", [ReceptionController::class, 'index'])->name('reception.pending.index');
    Route::post("/{user}", [ReceptionController::class, 'store'])->name('reception.pending.store');
});
Route::get('reception/Approved', [ReceptionController::class, 'approved'])->name('reception.Approved.index')
    ->middleware(['auth', 'role:admin,reception']);

Route::get('reception/reservations', [ReceptionController::class, 'reservations'])
    ->name('reception.reservations.index')->middleware(['auth', 'role:admin,reception']);
