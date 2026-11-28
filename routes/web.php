<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayananController;

// Route::get('/', function () {
//     return view('main');
// });

Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');


