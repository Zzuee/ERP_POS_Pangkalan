<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'no_kk',
        'name',
        'address',
        'category',
        'registration_type',
        'can_resell',
        'weekly_quota',
        'verification_status',
        'phone',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'weekly_quota' => 'integer',
            'can_resell' => 'boolean',
        ];
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'customer_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(ProductBooking::class);
    }

    public function resellerSales(): HasMany
    {
        return $this->hasMany(ResellerSale::class);
    }

    public function isReseller(): bool
    {
        return (bool) $this->can_resell || $this->registration_type === 'admin_reseller';
    }

    public function getAccountTypeLabelAttribute(): string
    {
        return $this->isReseller()
            ? 'Mitra LPG 3 Kg (Verifikasi Admin)'
            : 'Konsumen Umum';
    }

    /**
     * Get the default maximum weekly quota according to subsidy rules:
     * Rumah Tangga = 2 tabung/minggu, Usaha Mikro = 15 tabung/minggu.
     */
    public function getEffectiveWeeklyQuotaAttribute(): int
    {
        if ($this->weekly_quota > 0) {
            return $this->weekly_quota;
        }

        return $this->category === 'usaha_mikro' ? 15 : 2;
    }

    /**
     * Get the daily quota for Mitra (default 10 tabung/hari).
     */
    public function getEffectiveDailyQuotaAttribute(): int
    {
        if ($this->weekly_quota > 0 && $this->weekly_quota <= 10) {
            return $this->weekly_quota;
        }

        return 10;
    }

    public function getQuotaPeriodAttribute(): string
    {
        return $this->isReseller() ? 'harian' : 'mingguan';
    }

    public function getQuotaPeriodLabelAttribute(): string
    {
        return $this->isReseller() ? 'Hari' : 'Minggu';
    }

    public function getEffectiveQuotaAttribute(): int
    {
        return $this->isReseller()
            ? $this->effective_daily_quota
            : $this->effective_weekly_quota;
    }

    public function getCategoryLabelAttribute(): string
    {
        if ($this->isReseller()) {
            return 'Mitra';
        }

        return $this->category === 'usaha_mikro' ? 'Usaha Mikro' : 'Rumah Tangga';
    }

    /**
     * Calculate total subsidized LPG 3 Kg cylinders purchased by this NIK today (for Mitra daily quota).
     */
    public function usedQuotaToday(?Carbon $referenceDate = null): int
    {
        $ref = $referenceDate ? $referenceDate->copy() : now();

        return (int) $this->transactions()
            ->whereBetween('transaction_date', [$ref->copy()->startOfDay(), $ref->copy()->endOfDay()])
            ->where(function ($q) {
                $q->whereNull('product_id')
                    ->orWhereHas('product', fn ($pq) => $pq->where('is_subsidized', true));
            })
            ->sum('filled_cylinders_out');
    }

    public function remainingQuotaToday(?Carbon $referenceDate = null): int
    {
        return max(0, $this->effective_daily_quota - $this->usedQuotaToday($referenceDate));
    }

    /**
     * Calculate total subsidized LPG 3 Kg cylinders purchased by this NIK in the last 7 days.
     */
    public function usedQuotaLast7Days(?Carbon $referenceDate = null): int
    {
        $ref = $referenceDate ? $referenceDate->copy() : now();
        $startDate = $ref->copy()->subDays(6)->startOfDay();
        $endDate = $ref->copy()->endOfDay();

        return (int) $this->transactions()
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->where(function ($q) {
                $q->whereNull('product_id')
                    ->orWhereHas('product', fn ($pq) => $pq->where('is_subsidized', true));
            })
            ->sum('filled_cylinders_out');
    }

    public function remainingQuotaLast7Days(?Carbon $referenceDate = null): int
    {
        return max(0, $this->effective_weekly_quota - $this->usedQuotaLast7Days($referenceDate));
    }

    public function usedCurrentPeriodQuota(?Carbon $referenceDate = null): int
    {
        return $this->isReseller()
            ? $this->usedQuotaToday($referenceDate)
            : $this->usedQuotaLast7Days($referenceDate);
    }

    public function remainingCurrentPeriodQuota(?Carbon $referenceDate = null): int
    {
        return max(0, $this->effective_quota - $this->usedCurrentPeriodQuota($referenceDate));
    }

    public function pendingSubsidizedBookingQty(): int
    {
        return (int) $this->bookings()
            ->whereIn('status', ['pending', 'disetujui'])
            ->whereHas('product', fn ($q) => $q->where('is_subsidized', true))
            ->sum('quantity');
    }

    public function availableSubsidyQuotaForBooking(?Carbon $referenceDate = null): int
    {
        return max(0, $this->remainingCurrentPeriodQuota($referenceDate) - $this->pendingSubsidizedBookingQty());
    }

    public function resellerStockForProduct(Product $product): array
    {
        $bought = (int) $this->transactions()
            ->where(function ($q) use ($product) {
                if ($product->is_subsidized) {
                    $q->where('product_id', $product->id)->orWhereNull('product_id');
                } else {
                    $q->where('product_id', $product->id);
                }
            })
            ->sum('filled_cylinders_out');

        $sold = (int) $this->resellerSales()
            ->where('product_id', $product->id)
            ->sum('quantity_sold');

        $remaining = max(0, $bought - $sold);

        return [
            'bought' => $bought,
            'sold' => $sold,
            'remaining' => $remaining,
        ];
    }
}
