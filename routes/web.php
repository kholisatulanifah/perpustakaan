<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return redirect('/peminjaman');
});

Route::resource('peminjaman', PeminjamanController::class);
