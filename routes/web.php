<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Admin\JenisController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Seller\AircraftController;
use App\Http\Controllers\Seller\InquiryController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\DashboardController;



// Route public
Route::get('/', function () {
    return view('welcome');
});

Route::get('/catalog', [PublicController::class, 'catalog'])->name('catalog.index');
Route::get('/catalog/{id}', [PublicController::class, 'show'])->name('catalog.show');
Route::middleware(['auth', 'verified'])->group(function () {
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');

});


//Route admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function() {

    Route::get('/users/export-pdf', [UserController::class, 'exportPdf'])->name('users.export-pdf');
    Route::get('jenis/export', [JenisController::class, 'export'])->name('jenis.export');
    Route::get('jenis/trash', [JenisController::class, 'trash'])->name('jenis.trash');
    Route::get('/jenis/export-pdf', [JenisController::class, 'exportPdf'])->name('jenis.export-pdf');
    Route::post('jenis/{jeni}/restore', [JenisController::class, 'restore'])->name('jenis.restore');
    Route::delete('jenis/{jeni}/force-delete', [JenisController::class, 'forceDelete'])->name('jenis.forceDelete');
    Route::resource('jenis', JenisController::class)->parameters(['jenis' => 'jeni']);
    Route::get('users/export', [UserController::class, 'export'])->name('users.export');
    Route::resource('jenis', JenisController::class)->parameters(['jenis' => 'jeni']);
    Route::get('users/export', [UserController::class, 'export'])->name('users.export');
    Route::get('users/trash', [UserController::class, 'trash'])->name('users.trash');
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::delete('users/{id}/force-delete', [UserController::class, 'forceDelete'])->name('users.forceDelete');
    Route::resource('users', UserController::class);
    Route::get('transactions', [AdminTransactionController::class, 'index'])->name('admin.transactions.index');
});


//Route seller
Route::middleware(['auth', 'role:seller'])->prefix('seller')->group(function() {


    Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::patch('inquiries/{transaction}', [InquiryController::class, 'updateStatus'])->name('inquiries.updateStatus');
    Route::delete('inquiries/{transaction}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
    Route::get('aircraft/trash', [AircraftController::class, 'trash'])->name('aircraft.trash');
    Route::get('aircraft/restore/{id}', [AircraftController::class, 'restore'])->name('aircraft.restore'); // Mengubah ke POST agar konsisten
    Route::delete('aircraft/force-delete/{id}', [AircraftController::class, 'forceDelete'])->name('aircraft.forceDelete');
    Route::resource('aircraft', AircraftController::class);

});


// memuat route auth dari breeze
require __DIR__.'/auth.php';
