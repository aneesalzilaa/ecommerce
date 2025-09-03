<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    // الحقول التي يُسمح بتعبئتها
    protected $fillable = [
        'supplier_id',
        'amount',
    ];

    // العلاقة: كل دفعة تتبع لمورد
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}

