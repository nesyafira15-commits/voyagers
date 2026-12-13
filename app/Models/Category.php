<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    // Relasi: 1 Kategori memiliki banyak Kartu
    public function cards()
    {
        return $this->hasMany(Card::class);
    }
}