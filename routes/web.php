<?php

use App\Http\Controllers\CharacterController;
use Illuminate\Support\Facades\Route;

// Redirect the welcome page to your characters index
Route::get('/', function () {
    return redirect()->route('characters.index');
});

// Your character CRUD routes
Route::get('/characters', [CharacterController::class, 'index'])->name('characters.index');
Route::get('/characters/create', [CharacterController::class, 'create'])->name('characters.create');
Route::post('/characters', [CharacterController::class, 'store'])->name('characters.store');
Route::get('/characters/{character}/edit', [CharacterController::class, 'edit'])->name('characters.edit');
Route::put('/characters/{character}', [CharacterController::class, 'update'])->name('characters.update');
Route::delete('/characters/{character}', [CharacterController::class, 'destroy'])->name('characters.destroy');