<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\InvoiceController;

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

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('clients', ClientController::class);
Route::resource('debtors', DebtorController::class);
Route::resource('agents', AgentController::class);
Route::resource('invoices', InvoiceController::class);

// Invoice Print View
Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'show'])->name('invoices.print');
