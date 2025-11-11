<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coche;
use Faker\Factory as Faker;

class CocheSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 0; $i < 20; $i++) {
            Coche::create([
                'marca' => $faker->randomElement(['Toyota', 'Ford', 'BMW', 'Audi', 'Kia', 'Honda']),
                'modelo' => ucfirst($faker->word),
                'year' => $faker->numberBetween(2000, 2025),
                'precio' => $faker->randomFloat(2, 10000, 60000),
            ]);
        }
    }
}
