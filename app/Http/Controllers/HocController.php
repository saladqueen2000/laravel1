<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HocController extends Controller
{
    public function welcome() {
        $name = "Nguyễn Văn A"; 
        return view('welcome',['name' => $name]);
    }
}
