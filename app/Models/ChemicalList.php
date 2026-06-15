<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChemicalList extends Model
{
    use HasFactory;
    protected $table = 'chemical_lists';

    protected $fillable = [
        'chemical_order_id',
        'code',
        'cln',
        'channel',
        'batch',
        'min',
        'mean',
        'max',
        'std_time',
        'start',
        'end',
        'actual_start',
        'actual_end',
        'performance',
        'status',
    ];

    public function chemicalOrder()
    {
        return $this->belongsTo(ChemicalOrder::class, 'chemical_order_id');
    }
}
