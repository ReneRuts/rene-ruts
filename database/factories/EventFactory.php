<?php

namespace Database\Factories;

use App\Enums\EventType;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'type' => EventType::Event,
            'held_on' => fake()->date(),
            'location' => fake()->city(),
            'organizer_name' => fake()->company(),
            'organizer_url' => fake()->url(),
            'description_nl' => fake()->sentence(),
            'description_en' => fake()->sentence(),
            'url' => null,
            'people' => [
                ['name' => fake()->name(), 'linkedin_url' => 'https://www.linkedin.com/in/'.fake()->slug(2).'/'],
            ],
            'links' => [],
            'is_published' => true,
        ];
    }

    /**
     * Indicate that the event is a Tech&Meet.
     */
    public function techMeet(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => EventType::TechMeet,
        ]);
    }

    /**
     * Indicate that the event is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
