<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $qty = fake()->randomElement([1, 1, 1, 2]);
        $price = 19000;
        $total = $qty * $price;

        return [
            'invoice_number' => 'MAP-' . now()->format('Ymd') . '-' . fake()->unique()->numerify('####'),
            'customer_id' => Customer::factory(),
            'user_id' => User::factory(),
            'transaction_date' => now()->subDays(rand(0, 14)),
            'filled_cylinders_out' => $qty,
            'empty_cylinders_in' => $qty,
            'unit_price' => $price,
            'hpp_per_unit' => 16000,
            'total_amount' => $total,
            'paid_amount' => $total,
            'payment_method' => 'tunai',
            'subsidy_verified' => true,
            'notes' => 'Transaksi Subsidi Tepat LPG 3 Kg',
        ];
    }
}
