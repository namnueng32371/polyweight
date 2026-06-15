<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChemicalOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashBoardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    // ดึงข้อมูลทั้งหมด
    $totalOrders = ChemicalOrder::count();
    $successOrders = ChemicalOrder::where('status', 'success')->count();
    $pendingOrders = ChemicalOrder::where('status', 'pending')->count();
    $preparedByCounts = ChemicalOrder::select('prepared_by', DB::raw('count(*) as total'))
    ->whereNotNull('prepared_by') // กรองค่า NULL ออกไป
    ->where('prepared_by', '!=', '') // กรองค่าว่างออกไป
    ->groupBy('prepared_by')
    ->havingRaw('LENGTH(prepared_by) > 0') // ตรวจสอบว่าค่าต้องไม่เป็นค่าว่าง
    ->orderBy('total', 'desc')
    ->get();


    $chemicalNames = ChemicalOrder::select('chemical_name')->distinct()->get();
    $chemicalOrders = ChemicalOrder::select('order_number', 'created_at', 'status')
        ->latest('created_at')
        ->get();

    // กรองข้อมูลตามช่วงวันที่ (ถ้ามีการส่งค่ามา)
    $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
    $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;

    if ($startDate && $endDate) {
        $totalOrders = ChemicalOrder::whereBetween('created_at', [$startDate, $endDate])->count();
        $successOrders = ChemicalOrder::where('status', 'success')->whereBetween('created_at', [$startDate, $endDate])->count();
        $pendingOrders = ChemicalOrder::where('status', 'pending')->whereBetween('created_at', [$startDate, $endDate])->count();
        $preparedByCounts = ChemicalOrder::select('prepared_by', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('prepared_by')
            ->orderBy('total', 'desc')
            ->get();
        $chemicalNames = ChemicalOrder::select('chemical_name')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->distinct()
            ->get();
        $chemicalOrders = ChemicalOrder::select('order_number', 'created_at', 'status')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest('created_at')
            ->get();
    }

    return view('home.pages.dashboard.dashboard', compact(
        'totalOrders',
        'successOrders',
        'pendingOrders',
        'preparedByCounts',
        'chemicalNames',
        'chemicalOrders',
        'startDate',
        'endDate'
    ));
}

    // มีไว้ทำไมอ่าาไม่ได้ใช้นิ //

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
