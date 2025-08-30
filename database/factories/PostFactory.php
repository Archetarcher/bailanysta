<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user  = User::query()->where('email', 'test@example.com')->first();
        return [
            'title' => $this->faker->sentence(5),
            'text' => $this->faker->text,
            'user_id' => $user->id,
            'like_count' => $this->faker->randomDigit(),
            'created_at' => $this->faker->time
        ];
    }
}
