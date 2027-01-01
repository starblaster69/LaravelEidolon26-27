<?php

use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MoveController;
use App\Http\Controllers\PlaybookController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

//MY Routes:
Route::get('/', [HomeController::class, 'index']);

Route::get('/playbooks', [PlaybookController::class, 'index']);
Route::get('/playbooks/{name}', [PlaybookController::class, 'show']);

Route::get('/moves', [MoveController::class, 'index']);
Route::get('/moves/{playbook}', [MoveController::class, 'shortList']);
Route::get('/moves/{playbook}/{id}', [MoveController::class, 'show']);


// show shortlist (search and filter)
Route::get('/characters/search', [CharacterController::class, 'search']);
// show specific character (someone else's)

Route::middleware('auth')->group(function() {
    // create character form
    Route::get('/characters/new', function () {
        return view('characters.pickNew');});
    Route::get('/characters/new/{playbook}', [CharacterController::class, 'create']);
    // show shortlist (own characters)
    Route::get('/characters/own', [CharacterController::class, 'shortList']);
    Route::post('/characters/new', [CharacterController::class, 'store']);
    // show specific character (your own)
    Route::get('/characters/{id}', [CharacterController::class, 'show']);
    Route::get('/characters/{id}/edit', [CharacterController::class, 'edit']);
    Route::patch('/characters/{id}', [CharacterController::class, 'update']);
    Route::delete('/characters/{id}', [CharacterController::class, 'destroy']);
});


Route::middleware('guest')->group(function(){
    Route::get('/register', [RegistrationController::class, 'create']);
    Route::post('/register', [RegistrationController::class, 'store']);

    Route::get('/login', [SessionsController::class, 'create']);
    Route::post('/login', [SessionsController::class, 'store']);
});
Route::post('/logout', [SessionsController::class, 'destroy'])->middleware('auth');



//preloaded Routes:
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
