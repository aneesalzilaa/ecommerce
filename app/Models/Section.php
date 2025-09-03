<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    // الأعمدة التي يمكن تعبئتها تلقائيًا
    protected $fillable = ['name'];

    // العلاقة بين القسم والمنتجات (علاقة one-to-many)
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
