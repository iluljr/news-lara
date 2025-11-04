<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $question = fake()->sentence(8, true) . '?';

        return [
            'question' => $question,
            'slug' => Str::slug($question),
            'category' => fake()->randomElement(['Jaringan', 'Perangkat', 'Aplikasi', 'Keamanan']),
            'answer' => fake()->paragraphs(3, true),
            'is_published' => fake()->boolean(80),
            'published_at' => fake()->boolean(80)
                ? fake()->dateTimeBetween('-3 months', 'now')
                : null,
        ];
    }
}
