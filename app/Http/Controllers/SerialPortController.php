<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SerialPortData;
use Illuminate\Support\Facades\Log;

class SerialPortController extends Controller
{
    public function receiveData(Request $request)
    {
        // รับข้อมูลจาก Serial Port
        $data = $request->validate([
            'weight' => 'required|numeric',
            'min' => 'required|numeric',
            'max' => 'required|numeric',
        ]);

        // บันทึกข้อมูลลงในฐานข้อมูล
        SerialPortData::create($data);

        return response()->json(['message' => 'Data received successfully']);
    }

    public function getData()
    {
        // ส่งข้อมูลล่าสุดจาก Serial Port
        $latestData = SerialPortData::latest()->first();
        return response()->json($latestData);
    }
}
