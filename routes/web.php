<?php

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AssetController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('equipments', EquipmentController::class);
Route::resource('people', PersonController::class);
Route::resource('buildings', BuildingController::class)->except(['show']);
Route::resource('rooms', RoomController::class)->except(['show']);
Route::resource('assets', AssetController::class);

Route::view('/softwares', 'softwares.index')->name('softwares.index');
Route::view('/office-devices', 'office-devices.index')->name('office-devices.index');
