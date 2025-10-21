<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'id',
        'name',
        'description',
    ];

    // ✅ Add this relationship — no other change needed
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
