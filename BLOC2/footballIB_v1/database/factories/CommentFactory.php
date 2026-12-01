<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Event;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $eventId = Event::inRandomOrder()->value('id');
        $eventDate = Event::where('id', $eventId)->value('day');
        return [
            'comment' => $this->faker->sentence(),
            'user_id' => User::inRandomOrder()->value('id'),
            'event_id' => $eventId,
            'score' => $this->faker->numberBetween(1, 5),
            'status' => $this->faker->randomElement(['y', 'n']),
            'created_at' => $this->faker->dateTimeBetween($eventDate, 'now'),
            'updated_at' => now(),
        ];
    }
}
