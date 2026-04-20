<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotesController;

Route::get('/', function () {
    return redirect()->route('notes.index');
});

Route::resource('notes', NotesController::class);