<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JadwalControllerDone;
use App\Http\Controllers\NilaiControllerDone;
use App\Http\Controllers\KelasControllerDone;
use App\Http\Controllers\KurikulumControllerDone;

Route::get('/jadwal', [JadwalControllerDone::class, 'index']);
Route::get('/nilai', [NilaiControllerDone::class, 'index']);
Route::get('/kelas', [KelasControllerDone::class, 'index']);
Route::get('/kurikulum', [KurikulumControllerDone::class, 'index']);