<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;

// Redirect root to characters index
Route::get('/', function () {
    return redirect()->route('characters.index');
});

// Resource route for all character operations
Route::resource('characters', CharacterController::class);