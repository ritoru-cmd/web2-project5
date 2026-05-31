<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KategoriController;

Route::get('/', function () {
    return redirect()->route('inventaris.index');
});

Route::resource(
    'inventaris',
    InventarisController::class
);
Route::resource('kategori', KategoriController::class);
Route::post(
    '/kategori/quick-store',
    [KategoriController::class, 'quickStore']
)->name('kategori.quick-store');