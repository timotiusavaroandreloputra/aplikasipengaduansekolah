<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('index');
});

Auth::routes();



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/profile', [App\Http\Controllers\PelaporanController::class, 'profile'])->name('profile');


Route::resource('siswa', 'SiswaController')->middleware('auth');




Route::get('/user/siswa', 'SiswaController@siswaUser')->middleware('auth');

Route::get('/', 'PelaporanController@indexUser')->name('index');

Route::resource('kategori', 'KategoriController')->middleware('auth');

Route::resource('pelaporan', 'PelaporanController');
Route::resource('aspirasi', 'AspirasiController')->middleware('auth');

