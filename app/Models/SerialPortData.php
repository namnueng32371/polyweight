<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SerialPortData extends Model
{
    use HasFactory;

    protected $table = 'serial_port_data'; // กำหนดชื่อตารางให้ตรงกับที่สร้าง
    protected $fillable = ['weight', 'min', 'max'];
}
