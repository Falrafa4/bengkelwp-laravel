<?php

namespace Database\Factories;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'email' => fake()->unique()->safeEmail(),
            'customer_name' => fake()->name(),
            'password' => Hash::make('password'),
            'phone' => '08' . fake()->numerify('##########'),
            'account_type' => 'Pribadi',
            'company_name' => null,
            'role' => 'User',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
