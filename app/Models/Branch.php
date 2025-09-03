<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    // تحديد الجدول الذي سيتم التعامل معه في قاعدة البيانات
    protected $table = 'branches';

    // الحقول المسموح بتحديثها
    protected $fillable = [
        'name',  // اسم الفرع
        'location',  // موقع الفرع
    ];

    // العلاقات: إذا كانت هناك علاقات مع جداول أخرى (مثال: علاقة مع الموردين، الأقسام، إلخ)
    // على سبيل المثال:
    // public function suppliers() {
    //     return $this->hasMany(Supplier::class);
    // }
}
