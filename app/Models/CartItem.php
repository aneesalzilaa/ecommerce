<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'product_id', 'quantity', 'size', 'order_id'];

    protected $casts = [
        'size' => 'array', // تحويل الحقل إلى مصفوفة عند استرجاعه
    ];

    // علاقة مع المنتج
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // علاقة مع الزبون
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // علاقة مع الطلب

}
