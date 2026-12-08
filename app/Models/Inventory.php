<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'filled_stock',
        'empty_stock',
        'damaged_stock',
        'unit_price',
        'hpp_price',
        'do_incoming',
        'do_reference',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'filled_stock' => 'integer',
            'empty_stock' => 'integer',
            'damaged_stock' => 'integer',
            'unit_price' => 'decimal:2',
            'hpp_price' => 'decimal:2',
            'do_incoming' => 'integer',
        ];
    }

    public function getTotalPhysicalCylindersAttribute(): int
    {
        return (int) $this->filled_stock + (int) $this->empty_stock + (int) $this->damaged_stock;
    }

    /**
     * Get the latest active inventory snapshot (or create initial baseline if empty).
     */
    public static function current(): self
    {
        $latest = self::orderByDesc('date')->orderByDesc('id')->first();

        if (! $latest) {
            $latest = self::create([
                'date' => now()->toDateString(),
                'filled_stock' => 137,
                'empty_stock' => 45,
                'damaged_stock' => 2,
                'unit_price' => 19000,
                'hpp_price' => 16000,
                'do_incoming' => 180,
                'do_reference' => 'DO-PTM/2026/01/001',
                'notes' => 'Saldo awal stok fisik tabung LPG 3 Kg Pangkalan Aziz Barokah',
            ]);
        }

        return $latest;
    }
}
