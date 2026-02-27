<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Petugas\PetugasController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/', [AuthController::class,'login']);
Route::post('/login', [AuthController::class,'loginProses']);
Route::get('/logout', [AuthController::class,'logout']);

Route::middleware(['authmanual','role:admin'])->group(function(){

    Route::get('/admin/dashboard', function(){
        return view('admin.dashboard');
    });

});
Route::middleware(['authmanual','role:petugas'])->group(function(){

    Route::get('/petugas/dashboard', function(){
        return view('petugas.dashboard');
    });

});
Route::middleware(['authmanual','role:peminjam'])->group(function(){

    Route::get('/peminjam/dashboard', function(){
        return view('peminjam.dashboard');
    });

});



Route::middleware('authmanual')->group(function(){

    Route::get('/admin/user', [UserController::class,'index']);
    Route::get('/admin/user/create', [UserController::class,'create']);
    Route::post('/admin/user/store', [UserController::class,'store']);

    Route::get('/admin/user/edit/{id}', [UserController::class,'edit']);
    Route::post('/admin/user/update/{id}', [UserController::class,'update']);

    Route::get('/admin/user/delete/{id}', [UserController::class,'delete']);

});
Route::middleware('authmanual')->group(function(){

    Route::get('/admin/kategori', [KategoriController::class,'index']);
    Route::get('/admin/kategori/create', [KategoriController::class,'create']);
    Route::post('/admin/kategori/store', [KategoriController::class,'store']);
    Route::get('/admin/kategori/edit/{id}', [KategoriController::class,'edit']);
    Route::post('/admin/kategori/update/{id}', [KategoriController::class,'update']);
    Route::get('/admin/kategori/delete/{id}', [KategoriController::class,'delete']);

});
Route::middleware('authmanual')->group(function(){

    Route::get('/admin/alat',
    [AlatController::class,'index']);

    Route::get('/admin/alat/create',
    [AlatController::class,'create']);

    Route::post('/admin/alat/store',
    [AlatController::class,'store']);

    Route::get('/admin/alat/edit/{id}',
    [AlatController::class,'edit']);

    Route::post('/admin/alat/update/{id}',
    [AlatController::class,'update']);

    Route::get('/admin/alat/delete/{id}',
    [AlatController::class,'delete']);

});
Route::middleware('authmanual')->prefix('admin')->name('admin.')->group(function(){

    Route::resource('peminjaman', PeminjamanController::class);

});

Route::middleware(['authmanual', 'role:petugas'])->group(function() {
    // Dashboard / Persetujuan
    Route::get('/petugas/dashboard', [PetugasController::class, 'index']);
    Route::post('/petugas/setujui/{id}', [PetugasController::class, 'setujui']);

    // Monitoring
    Route::get('/petugas/monitoring', [PetugasController::class, 'monitoring']);
    Route::post('/petugas/kembali/{id}', [PetugasController::class, 'selesaiPinjam']);

    // Laporan
    Route::get('/petugas/laporan', [PetugasController::class, 'laporan']);
});
