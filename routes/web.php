<?php

use App\Http\Controllers\ContactsController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/home', [ContactsController::class, 'index'])->name('home');

Route::get('contacts', [ContactsController::class, 'index'])->name('contacts.index');
Route::get('/contacts/create', [\App\Http\Controllers\ContactsController::class, 'create'])->name('contacts.add');
Route::post('/contacts', [\App\Http\Controllers\ContactsController::class, 'store'])->name('contacts.store');
Route::get('/contacts/{id}/edit', [\App\Http\Controllers\ContactsController::class, 'edit'])->name('contacts.edit');
Route::put('/contacts/{id}', [\App\Http\Controllers\ContactsController::class, 'update'])->name('contacts.update');
Route::put('/contacts/{id}/delete', [\App\Http\Controllers\ContactsController::class, 'modal'])->name('contacts.show');
Route::delete('contacts/{id}', [\App\Http\Controllers\ContactsController::class, 'delete'])->name('contacts.delete');

Route::get('/contacts/export', [ExportController::class, 'export'])->name('contacts.export');
Route::get('/contacts/skeleton', [ExportController::class, 'skeleton'])->name('contacts.skeleton');
Route::post('/contacts/import', [ImportController::class, 'import'])->name('contacts.import');
