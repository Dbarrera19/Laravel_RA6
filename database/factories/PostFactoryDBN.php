<?php

namespace Database\Factories;

use App\Models\PostDBN;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactoryDBN extends Factory
{
    protected $model = PostDBN::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(6),
            'content' => $this->faker->paragraphs(5, true),
            'excerpt' => $this->faker->sentence(15),
            'views' => $this->faker->numberBetween(0, 1000),
            'category' => $this->faker->randomElement([
                'Tecnología', 'Noticias', 'Deportes', 'Salud'
            ]),
            'published_at' => $this->faker->optional()->dateTimeBetween('-1 year', 'now'),
            'is_published' => $this->faker->boolean(70),
        ];
    }
}
