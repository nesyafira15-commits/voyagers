<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameGuide extends Model
{
    protected $fillable = ['section', 'title', 'content'];
}