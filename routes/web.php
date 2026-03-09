<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ProductController;

Route::get('/', [PublicController::class, 'fnpgprincipale'])->name('rtpgprincipale');
// Questa route MOSTRA il form (in risposta a una GET)
Route::get('/product/create', [PublicController::class, 'fngetform'])->name('rtproductform');
// Questa route PROCESSA il form (in risposta a una POST)
Route::post('/product/create', [ProductController::class, 'fnProductStore'])->name('rtstoreproduct');
Route::get('/product/index', [ProductController::class, 'fnNsproductIndex'])->name('rtindexnsproducts');


