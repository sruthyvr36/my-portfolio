<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    public $fillable = [
        'name',
        'description',
        'items',
    ];
    protected $casts = [
        'items' => 'array',
    ];
}
