<?php

namespace Database\Factories;

use App\Models\Carrier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Carrier>
 */
class CarrierFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company().' Freight',
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'transport_mode' => fake()->randomElement(['sea', 'road', 'multimodal']),
            'contact_email' => fake()->companyEmail(),
            'contact_phone' => fake()->phoneNumber(),
            'website' => fake()->url(),
            'on_time_target_pct' => fake()->randomFloat(2, 85, 96),
            'is_active' => true,
        ];
    }
}
