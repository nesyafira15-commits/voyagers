<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'category_id',
        'target_name',
        'name',
        'effect',
        'point_or_coin',
        'image',
    ];

    // Relasi: Setiap Kartu dimiliki oleh 1 Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}