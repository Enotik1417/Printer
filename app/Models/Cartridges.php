<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cartridges extends Model
{
    protected $table = 'cartridges';

    public $timestamps = false;

    protected $fillable = [
        'brand',
        'model',
        'serial_number',
        'status',
        'condition_status',
    ];
}
