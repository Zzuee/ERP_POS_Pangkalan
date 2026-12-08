<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
{
    public function definition(): array
    {
        $category = fake()->randomElement([
            'gaji',
            'transport_bensin',
            'sewa_armada',
            'listrik',
            'operasional',
        ]);

        return [
            'expense_date' => now()->subDays(rand(0, 14))->toDateString(),
            'category' => $category,
            'expense_name' => 'Biaya Operasional ' . ucfirst($category),
            'amount' => fake()->randomElement([50000, 100000, 150000, 250000, 350000]),
            'notes' => 'Pengeluaran operasional rutin pangkalan',
        ];
    }
}
