<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    protected $fillable = [
        'applicant_id',
        'specialist_id',
        'printer_id',
        'installed_cartridge_id',
        'removed_cartridge_id',
        'broken_at',
        'closed_at',
        'problem_description',
        'work_done',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'broken_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'applicant_id');
    }

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'specialist_id');
    }

    public function printer(): BelongsTo
    {
        return $this->belongsTo(Printer::class, 'printer_id');
    }

    public function installedCartridge(): BelongsTo
    {
        return $this->belongsTo(Cartridges::class, 'installed_cartridge_id');
    }

    public function removedCartridge(): BelongsTo
    {
        return $this->belongsTo(Cartridges::class, 'removed_cartridge_id');
    }
}
