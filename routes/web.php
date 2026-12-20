<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\CategoryController;

// Halaman utama menuju daftar peralatan
Route::get('/', function () {
    return redirect()->route('equipments.index');
});

// CRUD peralatan
Route::resource('equipments', EquipmentController::class);

// Daftar kategori
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

// Hapus kategori
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');
