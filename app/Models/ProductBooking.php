<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'customer_id',
        'user_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_estimate',
        'status',
        'notes',
        'admin_notes',
        'handled_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_estimate' => 'decimal:2',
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

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public static function generateBookingCode(): string
    {
        $prefix = 'BKG-' . now()->format('Ymd') . '-';
        $lastToday = self::where('booking_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        if (! $lastToday) {
            $seq = 1;
        } else {
            $parts = explode('-', $lastToday->booking_code);
            $seq = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
