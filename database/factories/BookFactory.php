<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Testing\Fakes\Fake;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'title'         => $title,
            'slug'          => Str::slug($title),
            'description'   =>fake()->text(),
            'price'=>fake() ->randomFloat(2,200, 2000),
            'stock'=>fake() ->numberBetween(1, 10),
            'category_id'   => Category::inRandomOrder()->first()->id,
            'author_id'     => Author::inRandomOrder()->first()->id,
            ];

    }
}
