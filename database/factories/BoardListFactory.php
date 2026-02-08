<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BoardList>
 */
class BoardListFactory extends Factory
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
                'To Do',
                'In Progress',
                'In Review',
                'Done',
                'Backlog',
                'Ready for QA',
                'Blocked',
                'On Hold',
                fake()->monthName() . ' Tasks',
                'Week ' . fake()->numberBetween(1, 52),
            ]),
            'slug' => fake()->slug(),
            'board_id' => \App\Models\Board::inRandomOrder()->first()?->id ?? \App\Models\Board::factory(),
            'creator_id' => \App\Models\User::inRandomOrder()->first()?->id ?? \App\Models\User::factory()
        ];
    }
}
