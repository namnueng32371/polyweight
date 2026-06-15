<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Weight;

class WeightController extends Controller
{
    public function store(Request $request)
    {
        $weight = Weight::create([
            'value' => $request->input('value'),
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $weight
        ]);
    }

    public function latest() 
    { 
        $weight = Weight::latest()->first(); // ดึงค่าล่าสุดจาก DB

        return response()->json(['value' => $weight->value ?? "0.0"]);
    }
}