<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'branch_id', // إضافة العمود الخاص بالفرع
        'total_price',
        'total_profit',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // علاقة مع الفرع
    public function branch()
    {
        return $this->belongsTo(Branch::class); // ربط الطلب بالفرع
    }

    // إضافة علاقة مع CartItem

}
