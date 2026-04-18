<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');



Route::get('/admin/habitacion', [HabitacionController::class, 'index'])
    ->name('admin.habitacion.index');


Route::get('/admin/habitacion/create', [HabitacionController::class, 'create'])
    ->name('admin.habitacion.create');

Route::post('/admin/habitacion/create', [HabitacionController::class, 'store'])
    ->name('admin.habitacion.store');


Route::get('/admin/habitacion/{habitacion}/edit', [HabitacionController::class, 'edit'])
    ->name('admin.habitacion.edit');


Route::put('/admin/habitacion/{habitacion}', [HabitacionController::class, 'update'])
    ->name('admin.habitacion.update');


Route::delete('/admin/habitacion/{habitacion}', [HabitacionController::class, 'destroy'])
    ->name('admin.habitacion.destroy');