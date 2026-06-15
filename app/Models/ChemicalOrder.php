<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChemicalOrder extends Model
{
    use HasFactory;

    protected $table = 'chemical_orders';

    protected $fillable = [
        'order_number',
        'chemical_name',
        'quantity',
        'plan_time',
        'plan_start',
        'order_date',
        'prepared_by',
        'confirm_chemical',
        'status',
    ];

    // กำหนดค่าดีฟอลต์ให้กับ status
    protected $attributes = [
        'status' => 'pending', // ตัวอย่างค่าดีฟอลต์
    ];

    public function chemicalLists()
    {
        return $this->hasMany(ChemicalList::class, 'chemical_order_id');
    }
}
