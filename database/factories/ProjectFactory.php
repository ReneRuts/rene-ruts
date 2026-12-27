<?php

namespace Database\Factories;

use App\Enums\ProjectTheme;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->domainName(),
            'slug' => fake()->unique()->slug(2),
            'description_nl' => fake()->sentence(),
            'description_en' => fake()->sentence(),
            'url' => fake()->url(),
            'repository_url' => null,
            'image_path' => null,
            'theme' => ProjectTheme::Ocean,
            'tags' => [fake()->word()],
            'sort_order' => 0,
            'is_published' => true,
        ];
    }

    /**
     * Indicate that the project is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
