<?php

use App\Filament\Pages\QueueStatus;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarUmumController;
use App\Http\Controllers\DaftarAdminController;

Route::get('/',function(){
    return redirect('/admin/login');
});

Route::get('queue-status', QueueStatus::class)->name('queue.status');

Route::get('/daftar', [DaftarUmumController::class, 'create'])->name('queue.form');
Route::post('/daftar', [DaftarUmumController::class, 'store'])->name('queue.store');

Route::get('/admin/daftar-admin', [DaftarAdminController::class, 'create'])->name('admin.queue.form');
Route::post('/admin/daftar-admin', [DaftarAdminController::class, 'store'])->name('admin.queue.store');


Route::delete('/queues/clear', function () {
    \App\Models\Queue::truncate(); // Hati-hati, ini menghapus semua data
    return back()->with('message', 'Semua antrian berhasil dihapus.');
})->name('queues.clear');


Route::get('/welcome', function () {
    return view('form');
});