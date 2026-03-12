<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    protected $fillable = [
        'date',
        'weather',
        'mood',
        'note',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
