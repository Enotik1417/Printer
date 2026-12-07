<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';

    protected $fillable = [
        'login',
        'password',
        'full_name',
        'role',
        'office',
        'workplace_number',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'workplace_number' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (Employee $employee) {
            if (empty($employee->password)) {
                $employee->password = $employee->getOriginal('password');
            }
        });
    }
}
