<?php

use App\Http\Controllers\HocController;
use App\Http\Controllers\KhachSanController;
use App\Http\Controllers\SinhVienController;
use Illuminate\Support\Facades\Route;

Route::get('/hoc', [HocController::class, 'welcome']);
Route::get('/sinhvien', [SinhVienController::class, 'sinhVien']);
Route::get('/khachsan', [KhachSanController::class, 'khachSan']);