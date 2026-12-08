<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'user_id',
        'product_id',
        'booking_id',
        'transaction_date',
        'filled_cylinders_out',
        'empty_cylinders_in',
        'unit_price',
        'hpp_per_unit',
        'total_amount',
        'paid_amount',
        'payment_method',
        'subsidy_verified',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
            'filled_cylinders_out' => 'integer',
            'empty_cylinders_in' => 'integer',
            'unit_price' => 'decimal:2',
            'hpp_per_unit' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'subsidy_verified' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(ProductBooking::class, 'booking_id');
    }

    public function getProductNameAttribute(): string
    {
        return $this->product?->name ?? 'LPG 3 Kg (Bersubsidi)';
    }

    public function getProductUnitAttribute(): string
    {
        return $this->product?->unit ?? 'tabung';
    }

    public function getHppTotalAttribute(): float
    {
        return (float) $this->filled_cylinders_out * (float) ($this->hpp_per_unit ?: 16000);
    }

    public function getGrossProfitAttribute(): float
    {
        return (float) $this->total_amount - $this->hpp_total;
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'MAP-' . now()->format('Ymd') . '-';
        $lastToday = self::where('invoice_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        if (! $lastToday) {
            $seq = 1;
        } else {
            $parts = explode('-', $lastToday->invoice_number);
            $seq = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
