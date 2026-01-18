<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movie extends Model
{
    use HasFactory;

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'genre',
        'description',
        'director',
        'release_date',
        'duration_minutes',
        'rating',
        'showtimes',
        'is_active',
    ];

    protected $casts = [
        'release_date'      => 'date',
        'is_active'         => 'boolean',
        'duration_minutes'  => 'integer',
        'rating'            => 'float',
    ];
}
