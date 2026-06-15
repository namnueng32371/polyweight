<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChemicalOrder;
use App\Models\ChemicalList;

class AddChemicalOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create($orderId)
    {
        return view('home.pages.listchemicalorder.addchemical', compact('orderId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ตรวจสอบว่า request มีค่ามาไหม
        // dd($request->all());

        $validated = $request->validate([
            'chemical_order_id' => 'required|exists:chemical_orders,id',
            'code' => 'required|string|max:255',
            'cln' => 'nullable|string|max:255',
            'channel' => 'nullable|string|max:255',
            'batch' => 'nullable|string|max:255',
            'min' => 'nullable|numeric',
            'mean' => 'nullable|numeric',
            'max' => 'nullable|numeric',
            'std_time' => 'nullable|numeric',
            'start_time' => 'nullable|numeric',
            'end_time' => 'nullable|numeric',
        ]);

        ChemicalList::create($validated);

        return redirect()->route('chemical-orders.edit', $validated['chemical_order_id'])
                 ->with('success', 'เพิ่มสูตรเรียบร้อยแล้ว');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
