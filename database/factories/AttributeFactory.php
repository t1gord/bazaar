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
        $filterable = (rand(1, 10) > 8) ? 0 : 1;
        $active = (rand(1, 5) > 4) ? 0 : 1;

        return [
            'name' => $name,
            'filterable' => $filterable,
            'active' => $active,
        ];
    }
}
