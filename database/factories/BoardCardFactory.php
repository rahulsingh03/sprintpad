<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BoardCard>
 */
class BoardCardFactory extends Factory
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
                'Fix ' . fake()->word() . ' bug',
                'Update ' . fake()->word() . ' API',
                'Implement ' . fake()->word() . ' feature',
                'Refactor ' . fake()->word() . ' module',
                'Add ' . fake()->word() . ' validation',
                'Design ' . fake()->word() . ' page',
                'Review ' . fake()->word() . ' code',
                'Test ' . fake()->word() . ' functionality',
                'Document ' . fake()->word() . ' process',
                'Optimize ' . fake()->word() . ' performance',
            ]),
            'slug' => fake()->slug(),
            'description' => fake()->text(),
            'board_id' => \App\Models\Board::inRandomOrder()->first()?->id ?? \App\Models\Board::factory(),
            'list_id' => \App\Models\BoardList::inRandomOrder()->first()?->id ?? \App\Models\BoardList::factory(),
            'creator_id' => \App\Models\User::inRandomOrder()->first()?->id ?? \App\Models\User::factory(),
        ];
    }
}
