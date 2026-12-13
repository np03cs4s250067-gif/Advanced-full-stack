<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (! $admin) {
            $admin = User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'role' => 'admin',
            ]);
        }

        $demoUser = User::updateOrCreate(
            ['email' => 'layla@gmail.com'],
            [
                'name' => 'Layla',
                'password' => bcrypt('Password123'),
                'role' => 'user',
            ]
        );

        for ($i = 1; $i <= 50; $i++) {
            $number = str_pad((string) $i, 2, '0', STR_PAD_LEFT);

            Student::updateOrCreate(
                ['email' => $number.'@gmail.com'],
                [
                    'name' => 'student'.$number,
                    'phone' => fake()->numerify('988888##'),
                    'address' => 'Kathmandu',
                    'date_of_birth' => fake()->dateTimeBetween('-35 years', '-18 years')->format('Y-m-d'),
                ]
            );
        }

        for ($i = 1; $i <= 20; $i++) {
            $number = str_pad((string) $i, 2, '0', STR_PAD_LEFT);

            Course::updateOrCreate(
                ['name' => 'Course '.$number],
                [
                    'description' => 'Basic course '.$number,
                    'duration' => fake()->numberBetween(4, 12),
                    'fee' => fake()->randomFloat(2, 10000, 50000),
                    'difficulty' => fake()->randomElement(['Easy', 'Medium', 'Hard']),
                    'is_active' => true,
                    'user_id' => $demoUser->id,
                ]
            );
        }
    }
}
