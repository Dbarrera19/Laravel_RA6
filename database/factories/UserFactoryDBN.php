<?php

namespace Database\Factories;

use App\Models\UserDBN;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactoryDBN extends Factory
{
    protected $model = UserDBN::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'username' => $this->faker->unique()->userName(),
            'role' => $this->faker->randomElement(['admin', 'user']),
            'active' => $this->faker->boolean(90),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }
}
