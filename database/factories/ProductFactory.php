<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            1 => ['images/p6.jpg'], // Women
            2 => ['images/slide1.jpg','images/slide2.png','images/p1.jpg','images/p2.jpg','images/p3.jpg'], // Men
            3 => ['images/p4.jpg'], // Kids
        ];

        $brands = [1,2,3,4,5,6];
        $sizes = [7, 8, 9, 10, 11];

        $category_id = $this->faker->randomElement([1,2,3]);
        $image = $this->faker->randomElement($categories[$category_id]);

        $randomSizes = $this->faker->randomElements($sizes, $this->faker->numberBetween(1, 3));
        sort($randomSizes);

        return [
            'name' => $this->faker->word(),
            'price' => $this->faker->numberBetween(30,250),
            'category_id' => $category_id,
            'brand_id' => $this->faker->randomElement($brands),
            'image' => $image,
            'sizes' => $randomSizes
        ];
    }
}
