<?php

namespace Database\Factories;

use App\Models\Post_RBM;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post_RBM>
 */
class PostFactory_RBM extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Post_RBM::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Tecnología',
            'Ciencia',
            'Deportes',
            'Entretenimiento',
            'Negocios',
            'Salud',
            'Educación',
            'Arte',
            'Viajes',
            'Gastronomía'
        ];

        $isPublished = fake()->boolean(75); // 75% publicado
        $content = fake()->paragraphs(rand(3, 8), true);
        
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(rand(4, 10)),
            'content' => $content,
            'excerpt' => fake()->text(150),
            'views' => fake()->numberBetween(0, 10000),
            'category' => fake()->randomElement($categories),
            'published_at' => $isPublished ? fake()->dateTimeBetween('-1 year', 'now') : null,
            'is_published' => $isPublished,
        ];
    }

    /**
     * Indicate that the post is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    /**
     * Indicate that the post is a draft (not published).
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }

    /**
     * Indicate that the post has many views.
     */
    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'views' => fake()->numberBetween(5000, 50000),
        ]);
    }

    /**
     * Indicate that the post is from a specific category.
     */
    public function category(string $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => $category,
        ]);
    }
}
