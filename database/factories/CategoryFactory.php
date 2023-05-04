<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst($this->faker->words(rand(1, 3), true));
        $seo_title = 'Купить ' . $name . ' - Bazaar-Tex';
        $seo_keywords = str_replace(' ', ',', $this->faker->words(rand(3, 6), true));
        $seo_description = $this->faker->text(50);
        $description = $this->faker->text();
        $seo_url = Str::slug($name, '-');
        $parent_id = (rand(1, 4) > 1) ? rand(1, 30) : 0;
        $created_at = $this->faker->dateTimeBetween('-3 months', '-1 months');

        return [
            'name' => $name,
            'seo_title' => $seo_title,
            'seo_keywords' => $seo_keywords,
            'seo_description' => $seo_description,
            'description' => $description,
            'seo_url' => $seo_url,
            'parent_id' => $parent_id,
            'created_at' => $created_at,
            'updated_at' => $created_at,
        ];
    }
}
