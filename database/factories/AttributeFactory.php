<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attribute>
 */
class AttributeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->word();
        $value = $this->faker->words(rand(1, 3), true);
        $filterable = (rand(1, 10) > 8) ? 0 : 1;
        $active = (rand(1, 5) > 4) ? 0 : 1;
        $created_at = $this->faker->dateTimeBetween('-3 months', '-1 months');

        return [
            'name' => $name,
            'value' => $value,
            'filterable' => $filterable,
            'active' => $active,
            'created_at' => $created_at,
            'updated_at' => $created_at,
        ];
    }
}
