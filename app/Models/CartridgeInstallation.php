<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartridgeInstallation extends Model
{
    use HasFactory;

    protected $table = 'cartridge_installations';

    protected $fillable = [
        'printer_id',
        'cartridge_id',
        'installed_at',
        'removed_at',
    ];

    protected function casts(): array
    {
        return [
            'installed_at' => 'datetime',
            'removed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (CartridgeInstallation $installation) {
            if ($installation->cartridge_id) {
                $status = $installation->removed_at ? 'in_stock' : 'occupied';
                Cartridges::where('id', $installation->cartridge_id)
                    ->update(['status' => $status]);
            }
        });
    }

    public function printer(): BelongsTo
    {
        return $this->belongsTo(Printer::class, 'printer_id');
    }

    public function cartridge(): BelongsTo
    {
        return $this->belongsTo(Cartridges::class, 'cartridge_id');
    }
}
