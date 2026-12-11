<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public const DIFFICULTIES = ['Easy', 'Medium', 'Hard'];

    protected $fillable = [
        'name',
        'description',
        'duration',
        'fee',
        'difficulty',
        'is_active',
    ];

    protected $casts = [
        'duration' => 'integer',
        'fee' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
