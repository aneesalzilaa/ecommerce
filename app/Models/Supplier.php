<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    // الأعمدة التي يمكن تعبئتها تلقائيًا
    protected $fillable = [
        'name',           // اسم المورد
        'phone',          // رقم الهاتف
        'updated_at',     // التاريخ والوقت عند التحديث (اختياري)
        'created_at',     // التاريخ والوقت عند الإنشاء (اختياري)
    ];

    // العلاقة بين المورد والمنتجات (علاقة one-to-many)
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function payments()
{
    return $this->hasMany(Payment::class);
}
}
