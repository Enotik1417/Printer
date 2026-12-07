<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Printer extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'serial_number',
        'status',
        'condition_status',
        'office',
        'workplace_number',
    ];
}
