<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductRating extends Model
{
    // تأكد من أن الأعمدة التي سيتم تعبئتها من النموذج هي product_id، user_id، rating، و content
    protected $fillable = ['product_id', 'customer_id', 'rating', 'content'];

    // علاقة الـ ProductRating مع الـ Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // علاقة الـ ProductRating مع الـ Customer بدلاً من الـ User
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
