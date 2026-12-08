<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_date',
        'category',
        'expense_name',
        'amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public static function categoryLabels(): array
    {
        return [
            'gaji' => 'Gaji Karyawan (Bang Salman / Bang Cilik)',
            'sewa_armada' => 'Biaya Sewa Mobil (Pak Haji Umar)',
            'transport_bensin' => 'Bensin Mobil/Motor & Uang Jalan (UJ ke PT)',
            'listrik' => 'Beban Listrik Pangkalan',
            'operasional' => 'Operasional Rumah Tangga / Warung & Perlengkapan',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::categoryLabels()[$this->category] ?? ucfirst($this->category);
    }
}
