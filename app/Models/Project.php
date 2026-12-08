<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public $fillable = [
        'name',
        'description',
        'tech',
        'link',
        'status',
    ];
    protected $casts = [
        'tech' => 'array',
    ];
}
