<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    public $timestamps = false; // Karena hanya ada updated_at di migration

    protected $fillable = [
        'key',
        'value',
        'type',
        'label',
        'updated_at',
    ];

    protected $casts = [
        'updated_at' => 'datetime',
    ];
}
