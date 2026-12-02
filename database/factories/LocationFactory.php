<?php

namespace Database\Factories;

use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Port of '.fake()->city(),
            'code' => strtoupper(fake()->unique()->lexify('?????')),
            'city' => fake()->city(),
            'country' => fake()->country(),
            'type' => fake()->randomElement(['sea_port', 'inland_hub']),
            'latitude' => fake()->latitude(-50, 60),
            'longitude' => fake()->longitude(-130, 150),
            'timezone' => 'UTC',
            'is_monitored' => false,
        ];
    }
}
