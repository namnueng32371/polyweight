<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChemicalList;
use App\Models\ChemicalOrder;
use Carbon\Carbon;
use App\Models\Weight;

class ChemicalOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // ดึงรายการที่มีการยืนยันสารเคมีแล้ว
        $chemicallists = ChemicalList::with('chemicalOrder') // ใช้ with เพื่อดึงข้อมูล chemicalOrder ที่เชื่อมโยง
            ->whereHas('chemicalOrder', function ($query) {
                // ตรวจสอบว่า confirm_chemical มีค่า
                $query->whereNotNull('confirm_chemical');
            })
            ->paginate(10); // แสดง 10 รายการต่อหน้า


        return view('home.pages.chemicalorder.chemicalorder', compact('chemicallists'));
    }

    /**
     * ตรวจสอบ Barcode
     */
    public function checkBarcode(Request $request)
    {
        $barcode = $request->input('barcode');

        if (!$barcode) {
            return response()->json([
                'exists' => false,
                'message' => 'กรุณากรอกข้อมูล Barcode',
            ]);
        }

        $chemicalOrder = ChemicalOrder::where('order_number', $barcode)->first();

        if ($chemicalOrder) {
            // ดึงข้อมูล ChemicalList ที่เกี่ยวข้องพร้อม Pagination (5 แถวต่อหน้า)
            $chemicalLists = $chemicalOrder->chemicalLists()->paginate(5);

            // คำนวณวันที่และเวลา
            $calculatedDate = Carbon::parse('1900-01-01')->addDays($chemicalOrder->order_date - 2)->format('d/m/Y');
            $planTime = gmdate('H:i:s', $chemicalOrder->plan_time * 24 * 60 * 60);
            $planStart = gmdate('H:i:s', $chemicalOrder->plan_start * 24 * 60 * 60);

            // แปลงเวลาใน chemicalLists
            $formattedChemicalLists = $chemicalLists->map(function ($list) {
                return [
                    'code' => $list->code,
                    'cln' => $list->cln,
                    'channel' => $list->channel,
                    'batch' => $list->batch,
                    'min' => $list->min,
                    'mean' => $list->mean,
                    'max' => $list->max,
                    'std_time' => gmdate('H:i:s', $list->std_time * 24 * 60 * 60),
                    'start' => gmdate('H:i:s', $list->start * 24 * 60 * 60),
                    'end' => gmdate('H:i:s', $list->end * 24 * 60 * 60),
                ];
            });

            return response()->json([
                'exists' => true,
                'chemical' => [
                    'code' => $chemicalOrder->order_number,
                    'date' => $calculatedDate,
                    'prepared_by' => $chemicalOrder->prepared_by,
                    'name' => $chemicalOrder->chemical_name,
                    'quantity' => $chemicalOrder->quantity,
                    'plan_time' => $planTime,
                    'plan_start' => $planStart,
                ],
                'chemicalLists' => $formattedChemicalLists,
                'pagination' => [
                    'current_page' => $chemicalLists->currentPage(),
                    'last_page' => $chemicalLists->lastPage(),
                    'per_page' => $chemicalLists->perPage(),
                    'total' => $chemicalLists->total(),
                    'first_item' => $chemicalLists->firstItem(), // เพิ่ม first_item
                ],
            ]);

        }

        return response()->json([
            'exists' => false,
            'message' => 'ไม่พบถังสารเคมีนี้อยู่ในระบบ',
        ]);
    }

    /**
     * ดึงข้อมูล Order ที่ระบุ
     */
    public function getChemicalOrder(Request $request)
    {
        $orderNumber = $request->input('order_number');

        if (!$orderNumber) {
            return response()->json([
                'success' => false,
                'message' => 'กรุณากรอกข้อมูล Order Number',
            ]);
        }

        $chemicalOrder = ChemicalOrder::where('order_number', $orderNumber)->first();

        if ($chemicalOrder) {
            return response()->json([
                'success' => true,
                'data' => [
                    'order_number' => $chemicalOrder->order_number,
                    'order_date' => Carbon::parse('1900-01-01')->addDays($chemicalOrder->order_date - 2)->format('d/m/Y'),
                    'prepared_by' => $chemicalOrder->prepared_by,
                    'chemical_name' => $chemicalOrder->chemical_name,
                    'quantity' => $chemicalOrder->quantity,
                    'plan_time' => gmdate('H:i:s', $chemicalOrder->plan_time * 24 * 60 * 60),
                    'plan_start' => gmdate('H:i:s', $chemicalOrder->plan_start * 24 * 60 * 60),
                ],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'ไม่พบข้อมูล',
        ]);
    }

    /**
     * ดึงข้อมูลรายการที่ยืนยันแล้ว
     */
    public function getConfirmedChemicals(Request $request)
    {
        $orderNumber = $request->input('order_number');

        if (!$orderNumber) {
            return response()->json([
                'success' => false,
                'message' => 'กรุณากรอกข้อมูล Order Number',
            ]);
        }

        $chemicalOrder = ChemicalOrder::where('order_number', $orderNumber)
            ->whereNotNull('confirm_chemical')
            ->first();

        if ($chemicalOrder) {
            $chemicalLists = $chemicalOrder->chemicalLists;

            return response()->json([
                'success' => true,
                'data' => $chemicalLists,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'ไม่พบข้อมูลที่ยืนยันแล้ว',
        ]);
    }

    /**
     * ยืนยันรายการสารเคมี
     */
    public function confirmChemical($id)
    {
        $chemicalList = ChemicalList::findOrFail($id);

        $chemicalList->update([
            'performance' => 'Confirmed',
        ]);

        return redirect()->route('chemicalorder.index')
            ->with('success', 'สารเคมีได้รับการยืนยันแล้ว');
    }

    // เช็คสารเคมี ก่อน เริ่มจริง
    public function checkChemical(Request $request)
    {
        // รับค่า Barcode จาก request
        // $barcode = $request->input('barcode');

        // // ค้นหาชื่อสารเคมีในฐานข้อมูล
        // $chemical = ChemicalOrder::where('chemical_name', $barcode)->first();
        // if ($chemical) {
        //     // ถ้าพบชื่อสารเคมี
        //     return response()->json([
        //         'exists' => true,
        //         'chemical_name' => $chemical->chemical_name,
        //     ]);
        // } else {
        //     // ถ้าไม่พบชื่อสารเคมี
        //     return response()->json([
        //         'exists' => false,
        //     ]);
        // }

        $barcode = $request->input('barcode');

        // 1. หาใบสั่งจาก barcode
        $chemicalOrder = ChemicalOrder::where('chemical_name', $barcode)->first();

        if (!$chemicalOrder) {
            return response()->json([
                'exists' => false,
                'message' => 'ไม่พบใบสั่งเตรียมสารเคมี'
            ]);
        }

        // 2. ดึงรายการ chemical_list ด้วย chemical_order_id
        $chemicalList = ChemicalList::where('chemical_order_id', $chemicalOrder->id)
                                    ->orderBy('id')
                                    ->first();
        
        if (!$chemicalList) {
            return response()->json([
                'exists' => false,
                'message' => 'ไม่พบข้อมูล Min / Max'
            ]);
        }
        // 3. ส่ง min / max กลับไป
        return response()->json([
            'exists' => true,
            'chemical_name' => $chemicalOrder->chemical_name,
            'chemical_order_id' => $chemicalOrder->id,
            'min' => $chemicalList->min,
            'max' => $chemicalList->max,
        ]);
    }

    public function create()
    {
        return view('home.pages.listchemicalorder.create'); // กำหนดให้เป็นหน้าฟอร์มเพิ่มข้อมูล
    }

    public function destroy($id)
    {
        $chemicalOrder = ChemicalList::findOrFail($id);
        $chemicalOrder->delete();

        return redirect()->back()->with('success', 'รายการถูกลบเรียบร้อยแล้ว');
    }

    // public function getChemicalLimits($id)
    // {
    //     $chemicalList = ChemicalList::find($id);

    //     if (!$chemicalList) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'ไม่พบรายการสารเคมี'
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'data' => [
    //             'min' => $chemicalList->min,
    //             'max' => $chemicalList->max,
    //         ]
    //     ]);
    // }
}
