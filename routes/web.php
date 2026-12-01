<?php

 use App\Http\Controllers\ChirpController;
 use Illuminate\Support\Facades\Route;
 use App\Models\User;

 // login route
 // Automatically log in the first user for testing 
 Auth::login(User::first() ?? User::factory()->create(['name' => 'Default Staff']));

 Route::middleware(['auth'])->group(function () {
    Route::get('/chirps', [ChirpController::class, 'index'])->name('chirps.index');
    Route::post('/chirps', [ChirpController::class, 'store'])->name('chirps.store');
    Route::get('/chirps/{chirp}/edit', [ChirpController::class, 'edit'])->name('chirps.edit'); 
    Route::patch('/chirps/{chirp}', [ChirpController::class, 'update'])->name('chirps.update');
    Route::delete('/chirps/{chirp}', [ChirpController::class, 'destroy'])->name('chirps.destroy');
 });
 /*Route::get('/chirps', function () {
     $chirps = [
        ['message' => 'First chirp!'],
        ['message' => 'Hello Laravel!']
     ];
     
     return view('chirps.index', ['chirps' => $chirps]);
 });
 */