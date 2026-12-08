<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventory>
 */
class InventoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date' => now()->toDateString(),
            'filled_stock' => 137,
            'empty_stock' => 45,
            'damaged_stock' => 2,
            'unit_price' => 19000,
            'hpp_price' => 16000,
            'do_incoming' => 180,
            'do_reference' => 'DO-PTM/' . now()->format('Y/m') . '/' . rand(100, 999),
            'notes' => 'Pasokan DO Reguler Agen Pertamina',
        ];
    }
}
