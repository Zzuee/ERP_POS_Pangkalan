<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'unit',
        'price',
        'stock',
        'is_subsidized',
        'max_retail_qty',
        'max_reseller_qty',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_subsidized' => 'boolean',
            'is_active' => 'boolean',
            'max_retail_qty' => 'integer',
            'max_reseller_qty' => 'integer',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(ProductBooking::class);
    }

    public function resellerSales(): HasMany
    {
        return $this->hasMany(ResellerSale::class);
    }

    public function getEffectiveStockAttribute(): int
    {
        if ($this->is_subsidized) {
            return (int) Inventory::current()->filled_stock;
        }

        return (int) $this->stock;
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->is_subsidized) {
            return (float) Inventory::current()->unit_price;
        }

        return (float) $this->price;
    }

    /**
     * Harga sesuai tipe pelanggan:
     * Mitra menggunakan harga dasar; Pelanggan Umum +Rp 1.000 (LPG 3 Kg) / +Rp 2.000 (produk lainnya).
     */
    public function priceForCustomer(?Customer $customer): float
    {
        $base = $this->effective_price;

        if ($customer && $customer->isReseller()) {
            return $base;
        }

        return $base + 1000;
    }

    public function getTypeLabelAttribute(): string
    {
        return 'LPG 3 Kg Bersubsidi';
    }
}
