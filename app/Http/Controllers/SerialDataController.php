<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SerialDataController extends Controller
{
    public function getData()
    {
        // ดึงข้อมูลจาก localStorage ที่ถูกเก็บใน connectport.blade.php
        $weightData = session('weightData');

        // จำลองข้อมูล min และ max (คุณอาจต้องดึงข้อมูลจริงจาก database)
        $min = 10.00;
        $max = 100.00;

        // ส่งข้อมูลกลับไป
        return response()->json([
            'weight' => $weightData,
            'min' => $min,
            'max' => $max
        ]);
    }
}
