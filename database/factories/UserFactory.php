<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'rut' => fake()->unique()->numerify('########') . '-' . fake()->randomDigit(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'tipo_contrato' => fake()->randomElement(['planta', 'contrata', 'honorarios', 'practica']),
            'cargo' => fake()->optional()->jobTitle(),
            'remember_token' => Str::random(10),
        ];
    }
}
