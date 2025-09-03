<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'address', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * العلاقة مع CartItem (سلة التسوق)
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * العلاقة مع Orders
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * العلاقة مع Comments (التعليقات)
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function productRatings()
{
    return $this->hasMany(ProductRating::class);
}

}
