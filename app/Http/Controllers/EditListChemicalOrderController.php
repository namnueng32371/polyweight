<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChemicalOrder;
use App\Models\ChemicalList;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\DB;

class EditListChemicalOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chemicalOrders = ChemicalOrder::latest()->paginate(10);
        return view('home.pages.listchemicalorder.listchemicalorder', compact('chemicalOrders'));
    }

    private function convertTimeToDecimal($time)
    {
        try {
            $timeParts = explode(':', $time);
            $hours = (int) $timeParts[0];
            $minutes = isset($timeParts[1]) ? (int) $timeParts[1] : 0;

            return ($hours * 60 + $minutes) / 1440; // 1440 นาทีใน 1 วัน
        } catch (\Exception $e) {
            return null; // ถ้าแปลงไม่ได้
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
    $validated = $request->validate([
        'order_number' => 'required|string|max:255|unique:chemical_orders,order_number',
        'chemical_name' => 'required|string|max:255',
        'quantity' => 'required|string',
        'plan_time' => 'required|string',
        'plan_start' => 'nullable|string',
        'order_date' => 'required|date',
        'prepared_by' => 'nullable|string|max:255',
        'confirm_chemical' => 'nullable|string|max:255',
        'status' => 'required|string'
    ], [
        'order_number.unique' => 'เลขที่ใบสั่งเตรียมสารเคมีนี้มีอยู่แล้ว',
    ]);

    $validated['plan_time'] = $this->convertTimeToDecimal($request->plan_time);
    $validated['plan_start'] = $request->plan_start ? $this->convertTimeToDecimal($request->plan_start) : null;
    $validated['order_date'] = Date::PHPToExcel(\Carbon\Carbon::parse($request->order_date));

    ChemicalOrder::create($validated);

    return redirect()->route('chemical-orders.index')->with('success', 'บันทึกใบสั่งเตรียมสารเคมีเรียบร้อยแล้ว!');
}



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // DB::table('chemical_orders')->where('order_number', 'c5;muj 5')->delete();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // ค้นหาข้อมูล ChemicalOrder
        $chemicalOrder = ChemicalOrder::findOrFail($id);
        //dd($chemicalOrder);

        // แปลงวันที่จาก serial date number เป็นวันที่
        $chemicalOrder->order_date = Carbon::createFromFormat(
            'Y-m-d',
            \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($chemicalOrder->order_date)->format('Y-m-d')
        );

        // ค้นหารายการ ChemicalList ที่มี order_number ตรงกับ ChemicalOrder
        // $chemicallists = ChemicalList::where('order_number', $chemicalOrder->order_number)->paginate(10);
        $chemicallists = ChemicalList::where('chemical_order_id', $chemicalOrder->id)->paginate(5);
        //dd($chemicalOrder->order_number);
        //dd($chemicallists);

        // ส่งข้อมูลไปยัง view
        return view('home.pages.listchemicalorder.edit', compact('chemicalOrder', 'chemicallists'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'order_number' => 'required|string|max:255',
            'order_date' => 'required|date',
            'chemical_name' => 'required|string|max:255',
            'plan_time' => 'required|string',
            'plan_start' => 'required|string',
            'prepared_by' => 'nullable|string|max:255',
            'quantity' => 'required|string',
        ]);

        $chemicalOrder = ChemicalOrder::findOrFail($id);

        // แปลงเวลา
        $data = $request->all();
        $data['plan_time'] = $this->convertTimeToDecimal($request->plan_time);
        $data['plan_start'] = $this->convertTimeToDecimal($request->plan_start);
        $data['order_date'] = Date::PHPToExcel(Carbon::parse($request->order_date));

        $chemicalOrder->update($data);

        return redirect()->route('home.pages.listchemicalorder.edit')->with('success', 'รายการถูกแก้ไขเรียบร้อยแล้ว');
    }
    
}
