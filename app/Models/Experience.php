<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    public $fillable = [
        'role',
        'company',
        'period',
        'points',
    ];
    protected $casts = [
        'points' => 'array',
    ];
}
