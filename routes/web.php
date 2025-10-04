<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HalamananutamaController;
use App\Http\Controllers\pendonorcontroller;
use App\Http\Controllers\DaftarDonorController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('dashboard');
// });

// login
Route::middleware(['guest'])->group(function () {
    Route::get('/', [HalamananutamaController::class, 'index']);
    Route::get('/utama', [HalamananutamaController::class, 'utama'])->name('utama');
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [LoginController::class, 'indexregister'])->name('register');
    Route::post('/register', [LoginController::class, 'register']);
});

Route::middleware(['auth'])->group(function () {
    // dasboard
    Route::get('/utama', [HalamananutamaController::class, 'utama']);
    Route::get('/eror', [HalamananutamaController::class, 'home']);
    Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'index']);
    Route::get('dasboard/admin', [App\Http\Controllers\DashboardController::class, 'admin'])->middleware('userAkses:admin');
    Route::get('/logout', [LoginController::class, 'logout']);

    // halaman users
Route::get('/users', [App\Http\Controllers\UsersController::class, 'index']);
Route::get('/users/create', [App\Http\Controllers\UsersController::class, 'create']);
Route::post('/users', [App\Http\Controllers\UsersController::class, 'store']);
Route::get('/users/{users}/edit', [App\Http\Controllers\UsersController::class, 'edit']);
Route::put('/users/{users}', [App\Http\Controllers\UsersController::class, 'update']);
Route::delete('/users/{users}', [App\Http\Controllers\UsersController::class, 'destroy']);

// halaman stok darah
Route::get('/darah', [App\Http\Controllers\DarahController::class, 'index']);
Route::get('/darah/create', [App\Http\Controllers\DarahController::class, 'create']);
Route::post('/darah', [App\Http\Controllers\DarahController::class, 'store']);
Route::get('/darah/{darah}/edit', [App\Http\Controllers\DarahController::class, 'edit']);
Route::put('/darah/{darah}', [App\Http\Controllers\DarahController::class, 'update']);
Route::delete('/darah/{darah}', [App\Http\Controllers\DarahController::class, 'destroy']);

// halaman stok darah
Route::get('/stok', [App\Http\Controllers\StokController::class, 'stok']);
Route::get('/daftar', [App\Http\Controllers\StokController::class, 'daftar']);
Route::post('/daftar', [App\Http\Controllers\DaftarController::class, 'store']);
Route::get('/pengambilan', [App\Http\Controllers\StokController::class, 'pengambilan']);

// halaman stok darah
Route::get('/pendaftar', [App\Http\Controllers\DaftarController::class, 'index']);
Route::delete('/pendaftar/{pendaftar}', [App\Http\Controllers\DaftarController::class, 'destroy']);

// halaman stok darah
Route::get('/jadwal', [App\Http\Controllers\JadwalController::class, 'index']);
Route::get('/jadwal/create', [App\Http\Controllers\JadwalController::class, 'create']);
Route::post('/jadwal', [App\Http\Controllers\JadwalController::class, 'store'])->name('jadwal.store');
Route::get('/jadwal/{jadwal}/edit', [App\Http\Controllers\JadwalController::class, 'edit']);
Route::put('/jadwal/{jadwal}', [App\Http\Controllers\JadwalController::class, 'update']);
Route::delete('/jadwal/{jadwal}', [App\Http\Controllers\JadwalController::class, 'destroy']);
Route::post('/jadwal/ditolak', [App\Http\Controllers\JadwalController::class, 'tolak'])->name('jadwal.tolak');

// pndonor
Route::get('pendonor', [App\Http\Controllers\pendonorcontroller::class, 'index'])->name('pendonor');
Route::post('buatDonor', [App\Http\Controllers\pendonorcontroller::class, 'store'])->name('buat-donor');
Route::get('pendonor/create', [App\Http\Controllers\pendonorcontroller::class, 'create'])->name('create-pen');
Route::get('pendonor/show', [App\Http\Controllers\pendonorcontroller::class, 'show'])->name('show');
Route::delete('/donor/{id}', [App\Http\Controllers\pendonorController::class, 'destroy']);
});

Route::get('/home', function () {
    return redirect('/eror');
});



//daftar donor
Route::get('/form-daftar-donor', [DaftarDonorController::class, 'index'])->name('form.daftar.donor');
Route::post('/daftar-donor', [DaftarDonorController::class, 'store'])->name('daftar-donor.store');