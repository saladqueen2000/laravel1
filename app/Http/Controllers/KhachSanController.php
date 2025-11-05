<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KhachSanController extends Controller
{
    public function khachSan(Request $request){
        $tenKS = "Khách sạn Ánh Dương";
        $diaChi = "123 Trần Phú, TP. Đà Nẵng";
        $soSao = 4;
        $giaPhong = "1.200.000 VNĐ / đêm";
        $moTa = "Khách sạn nằm gần biển, có hồ bơi và nhà hàng sang trọng."; 
        return view("khachSan", ['tenKS' => $tenKS, 'diaChi' => $diaChi, 'soSao' => $soSao, 'giaPhong' => $giaPhong, 'moTa' => $moTa ]);
    }
}
