<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){ return redirect()->route('contacts.index'); });

Route::resource('contacts', ContactController::class);

// import routes
Route::get('contacts/import', [ContactController::class, 'importForm'])->name('contacts.import.form');
Route::post('contacts/import', [ContactController::class, 'import'])->name('contacts.import');
