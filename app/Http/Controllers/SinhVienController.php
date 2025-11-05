<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SinhVienController extends Controller
{
    public function sinhVien(Request $request){
        $hoTen = "Nguyễn Văn B";
        $msv = "SV12345";
        $lop = "CNTT1";
        $nghanhHoc = "Công nghệ thông tin";
        $namHoc = 2025; 
        return view("sinhVien", ['hoTen' => $hoTen, 'msv' => $msv, 'lop' => $lop, 'nghanhHoc' => $nghanhHoc, 'namHoc' => $namHoc ]);
    }
}
