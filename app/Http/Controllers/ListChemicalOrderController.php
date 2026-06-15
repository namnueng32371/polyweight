<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ChemicalDataImport;
use App\Models\ChemicalOrder;
use App\Models\ChemicalList;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;


class ListChemicalOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $chemicalOrders = ChemicalOrder::paginate(5); // แสดงรายการ 5 รายการต่อหน้า

        // ส่งข้อมูลไปยัง View
        return view('home.pages.listchemicalorder.listchemicalorder', compact('chemicalOrders'));

    }

    public function importExcelData(Request $request)
    {
        $request->validate([
            'import_file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            // เรียกใช้งาน Import class พร้อมดักจับ error
            $import = new ChemicalDataImport();
            Excel::import($import, $request->file('import_file'));

            // ตรวจสอบว่ามีข้อผิดพลาดจากการ Import หรือไม่
            if (Session::has('error')) {
                return redirect()->back()->withErrors(['import_file' => Session::get('error')]);
            }

            return redirect()->back()->with('success', 'ข้อมูล Excel ถูกอัพโหลดเข้าไปแล้ว');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['import_file' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
