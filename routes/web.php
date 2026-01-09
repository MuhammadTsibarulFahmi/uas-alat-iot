<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatKesehatanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Route utama aplikasi
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Route Alat Kesehatan (Protected by Auth)
|--------------------------------------------------------------------------
| Semua fitur CRUD hanya bisa diakses setelah login
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::resource('alat', AlatKesehatanController::class);
});

/*
|--------------------------------------------------------------------------
| Route Authentication (Login, Register, dll)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
