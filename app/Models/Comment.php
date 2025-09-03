<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    // تحديد الحقول القابلة للتحديث عبر الـ Mass Assignment
    protected $fillable = ['customer_id', 'product_id', 'content'];

    /**
     * علاقة التعليق بالزبون (Customer)
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * علاقة التعليق بالمنتج (Product)
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
