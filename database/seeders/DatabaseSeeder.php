<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserDBN;
use Database\Factories\PostFactoryDBN;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        UserDBN::factory()
            ->count(5)
            ->has(
                PostFactoryDBN::new()->count(3),
                'posts'
            )
            ->create();
    }
}
