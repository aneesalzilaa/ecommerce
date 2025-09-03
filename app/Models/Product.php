<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable; // ✅ إضافة هذا السطر

class Product extends Model
{
    use HasFactory, Notifiable; // ✅ تضمين Notifiable لتفعيل الإشعارات

    protected $fillable = [
        'name',
        'purchase_price',
        'sale_price',
        'profit',
        'supplier_id',
        'section_id',
        'sizes',
        'quantity',
        'image',
    ];

    protected $casts = [
        'sizes' => 'array', // التعامل مع القياسات كمصفوفة (Array)
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * العلاقة مع CartItem (سلة التسوق)
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * العلاقة مع OrderItem (عناصر الطلب)
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * العلاقة مع التعليقات (Comments)
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function ratings()
    {
        return $this->hasMany(ProductRating::class);
    }
}
