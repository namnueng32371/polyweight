<?php

namespace App\Imports;

use App\Models\ChemicalOrder;
use App\Models\ChemicalList;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeSheet;
use Illuminate\Support\Facades\Session;


class ChemicalDataImport implements WithHeadingRow, WithEvents
{
    protected $headerData;
    protected $chemicalOrderId;

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function (BeforeSheet $event) {
                $sheet = $event->getSheet()->getDelegate()->toArray(null, true, true, true);

                $orders = [];
                $currentOrder = null;

            foreach ($sheet as $rowIndex => $row) {
                // ตรวจจับว่าเจอ header ใหม่ (เช่น cell B มีค่า "รหัสสูตร")
                // ถ้าเจอข้อมูล order_number (เช่น Axxxx)
                if (isset($row['C']) && preg_match('/^A\d+/', $row['C'])) {
                    $currentOrder['order_number'] = $row['C'];
                    $currentOrder['chemical_name'] = $row['D'];
                    $currentOrder['quantity'] = $row['G'];
                    $currentOrder['plan_time'] = $row['J'];
                    $currentOrder['plan_start'] = $sheet[$rowIndex+1]['C'];
                    $currentOrder['order_date'] = $sheet[1]['H'];
                    $currentOrder['prepared_by'] = $sheet[1]['K'];
                    $currentOrder['confirm_chemical'] = $sheet[3]['L'];
                    $currentOrder['status'] = $sheet[4]['L'];
                    //dd($currentOrder);
                }

                if (isset($row['B']) && trim($row['B']) === 'รหัสสูตร') {
                    // ถ้ามี order ที่เก็บอยู่แล้ว → push ลง array
                    //dd($currentOrder,$row['B']);
                    if ($currentOrder) {
                        $currentOrder += [
                        'header_row' => $rowIndex,
                        'rows' => [],
                        ];
                        //$orders[] = $currentOrder;
                    }
                    //dd($currentOrder,$orders);
                }
                // ถ้าเป็นข้อมูล detail (หลัง header)
                if ($currentOrder && isset($row['B']) && $row['B'] !== 'รหัสสูตร') {
                    $currentOrder['rows'][] = [
                        'code' => $row['B'],
                        'cln' => $row['C'],
                        'channel' => $row['D'],
                        'batch' => $row['E'],
                        'min' => $row['F'],
                        'mean' => $row['G'],
                        'max' => $row['H'],
                        'std_time' => $row['I'],
                        'start' => $row['J'],
                        'end' => $row['K'],
                    ];
                }
                
                if ($row['C'] == null && $rowIndex != 2) {
                    $orders[] = $currentOrder;
                    $currentOrder = null;
                }
                
            }
            //dd($currentOrder,$orders);

            // บันทึกลง DB
            foreach ($orders as $order) {
                $chemicalOrder = ChemicalOrder::create([
                    'order_number' => $order['order_number'],
                    'chemical_name' => $order['chemical_name'],
                    'quantity' => $order['quantity'],
                    'plan_time' => $order['plan_time'],
                    'plan_start' => $order['plan_start'],
                ]);

                foreach ($order['rows'] as $detail) {
                    ChemicalList::create(array_merge($detail, [
                        'chemical_order_id' => $chemicalOrder->id,
                    ]));
                }
            }}
        ];
    }
}
