<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = fake()->firstname();
        $surname1 = fake()->lastName();
        $surname2 = fake()->lastName();
        $email = strtolower( Str::slug(mb_substr($firstName, 0, 1) . 
                                       $surname1 . 
                                       mb_substr($surname2, 0, 1)) . 
                                       '@footballib.com' );
        $password = Hash::make('12345678');
        $role_id = Role::where('name', 'visitant')->value('id');
        return [
            'first_name' => $firstName,
            'last_name' => $surname1 . ' ' . $surname2,
            'dni' => fake()->unique()->regexify('[0-9]{8}[A-Z]'),
            'email' => $email,
            'phone' => fake()->phoneNumber(),
            'email_verified_at' => now(),
            'password' => $password,
            'role_id' => $role_id,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
