<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command->info('Seeders padrão ignorados — ambiente production.');

            return;
        }

        $this->call([
            ExerciseSeeder::class,
            WorkoutSeeder::class,
            WorkoutExerciseSeeder::class,
        ]);
    }
}