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

        for ($i = 1; $i <= 50; $i++) {
            Student::updateOrCreate(
                ['email' => sprintf('student%02d@example.com', $i)],
                [
                    'name' => fake()->name(),
                    'phone' => fake()->numerify('98########'),
                    'address' => fake()->address(),
                    'date_of_birth' => fake()->dateTimeBetween('-35 years', '-18 years')->format('Y-m-d'),
                ]
            );

            $course = Course::make([
                'name' => fake()->words(fake()->numberBetween(2, 4), true),
                'description' => fake()->paragraph(),
                'duration' => fake()->numberBetween(4, 52),
                'fee' => fake()->randomFloat(2, 1000, 50000),
                'difficulty' => fake()->randomElement(['Easy', 'Medium', 'Hard']),
                'is_active' => fake()->boolean(85),
            ]);

            $course->forceFill(['user_id' => $admin->id])->save();
        }
    }
}
