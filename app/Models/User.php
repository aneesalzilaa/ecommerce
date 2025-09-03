<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification; // تأكد من استيراد الفئة Notification

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // ← تمت إضافتها هنا
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // دالة تفيدك بالتحقق إذا المستخدم أدمن
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * العلاقة مع الإشعارات
     */
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }
}
