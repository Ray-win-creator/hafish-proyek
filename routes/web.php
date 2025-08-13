<?php

use App\Http\Controllers\Laravellatihan5Controller;
use App\Http\Controllers\menucontroller;
use App\Http\Controllers\restaurant;
use App\Http\Controllers\restorancontroller;
use App\Models\Laravellatihan5;
use Illuminate\Support\Facades\Route;

Route::get('/menu', [menucontroller::class, 'index'])->name('menu.index');
Route::get('/menu/create', [menucontroller::class, 'create'])->name('menu.create');
Route::post('/menu', [menucontroller::class, 'store'])->name('menu.store');
Route::get('/menu/{id}/edit', [menucontroller::class, 'edit'])->name('menu.edit');
Route::put('/menu/{id}', [menucontroller::class, 'update'])->name('menu.update');
Route::delete('/menu/{id}', [menucontroller::class, 'destroy'])->name('menu.destroy');


Route::resource('laravel5s', Laravellatihan5Controller::class);