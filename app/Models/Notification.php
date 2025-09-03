<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications'; // تحديد الجدول المرتبط

    protected $fillable = [
        'type',
        'data',
        'read_at',
        'notifiable_id',
        'notifiable_type',
        'created_by', // التأكد من إضافة الحقول التي تحتاجها
    ];
}
