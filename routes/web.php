<?php

use App\Http\Controllers\JenisController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\KotakmasukController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\MpengaduanContoller;
use App\Http\Controllers\MpengaduanloginController;
use App\Http\Controllers\MprofilController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;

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

//admin
Route::get('/loginadmin',[LoginController::class,'index']);
Route::post('/masukadmin',[LoginController::class,'login']);
Route::post('/logoutadmin',[LoginController::class,'logout']);

Route::middleware(['administrator'])->group(function() {
Route::get('/dashboard',[LoginController::class,'dashboard'])->middleware('auth');
Route::resource('/kotakmasuk',KotakmasukController::class)->middleware('auth');
Route::resource('/tanggapan',TanggapanController::class)->middleware('auth');
Route::get('/datamasyarakat',[MasyarakatController::class,'datamasyarakat'])->middleware('auth');
Route::get('/datamasyarakat/{id}',[MasyarakatController::class,'show'])->middleware('auth');
Route::delete('/datamasyarakat/{id}',[MasyarakatController::class,'destroy'])->middleware('auth');
Route::resource('/user',UserController::class)->middleware('auth');
Route::resource('/laporan',LaporanController::class)->middleware('auth');
Route::resource('/jenispengaduan',JenisController::class)->middleware('auth');
Route::resource('/profil',ProfilController::class)->middleware('auth');
Route::get('/ubahpassword',[ProfilController::class,'edit'])->middleware('auth');
Route::put('/ubahpassword/{id}',[ProfilController::class,'ubahpassword'])->middleware('auth');
});

// Route::get('/tess', function () {
//     return view('lv_administrator.print');
// });

//masyarakat
Route::get('/loginaplikasi',[LoginController::class,'loginmasyarakat'])->name('login');
Route::post('/logout',[MpengaduanloginController::class,'logout'])->name('logoutmasyarakat');
Route::get('/daftar',[LoginController::class,'register']);
Route::post('/daftar',[LoginController::class,'daftar']);
Route::get('/',[MpengaduanloginController::class,'index']);
Route::post('/masuk',[MpengaduanloginController::class,'login']);

Route::middleware(['masyarakat'])->group(function() {
Route::resource('/beranda',MpengaduanContoller::class)->middleware('auth');
Route::resource('/profilpengguna',MprofilController::class)->middleware('auth');
Route::get('/password',[MprofilController::class,'create'])->middleware('auth');
Route::put('/password/{id}',[MprofilController::class,'ubahpassword'])->middleware('auth');
});
// Route::get('/profilpengguna',[MprofilController::class,'index']);
