<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    public function definition(): array
    {
        $category = fake()->randomElement(['rumah_tangga', 'rumah_tangga', 'rumah_tangga', 'usaha_mikro']);

        return [
            'nik' => '367406' . fake()->unique()->numerify('##########'),
            'no_kk' => '367406' . fake()->numerify('##########'),
            'name' => fake('id_ID')->name(),
            'address' => 'Jl. Surya Kencana RT 0' . rand(1, 9) . '/RW 0' . rand(1, 6) . ', Pamulang, Tangerang Selatan',
            'category' => $category,
            'weekly_quota' => $category === 'usaha_mikro' ? 15 : 2,
            'verification_status' => 'terverifikasi',
            'phone' => '08' . fake()->numerify('##########'),
            'notes' => $category === 'usaha_mikro' ? 'UMKM Kuliner / Warung Makan' : 'Warga RT setempat',
        ];
    }
}
