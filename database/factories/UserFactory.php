<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $name = fake('id_ID')->name();

        return [
            'name' => $name,
            'username' => Str::slug($name, '_') . rand(10, 99),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'admin',
            'phone' => '0812' . fake()->numerify('########'),
            'pangkalan_name' => 'PANGKALAN AZIZ BAROKAH',
            'remember_token' => Str::random(10),
        ];
    }

    public function pemilik(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'pemilik',
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    public function mitra(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'mitra',
        ]);
    }

    public function customer(): static
    {
        return $this->mitra();
    }
}
