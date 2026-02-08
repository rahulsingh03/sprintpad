<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Board>
 */
class BoardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement([
                fake()->monthName() . ' Backlog',
                fake()->monthName() . ' Sprint',
                fake()->company() . ' Project',
                fake()->word() . ' App Development',
                fake()->word() . ' Data Modelling',
                'Project ' . fake()->word(),
                'Sprint ' . fake()->numberBetween(1, 20),
                fake()->catchPhrase(),
            ]),
            'slug' => fake()->slug(),
            'owner_id' => \App\Models\User::inRandomOrder()->first()?->id ?? \App\Models\User::factory(),
        ];
    }
}