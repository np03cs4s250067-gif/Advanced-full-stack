<?php

namespace Tests\Feature\Api;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_api_supports_crud_and_returns_student_resources(): void
    {
        $existingStudent = Student::create($this->studentData());

        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonPath('data.0.email', 'ada@example.test');

        $this->getJson("/api/students/{$existingStudent->id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Ada Lovelace')
            ->assertJsonPath('data.date_of_birth', '1815-12-10');

        $this->postJson('/api/students', [
            ...$this->studentData(),
            'name' => 'Grace Hopper',
            'email' => 'grace@example.test',
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Grace Hopper');

        $createdStudent = Student::query()
            ->where('email', 'grace@example.test')
            ->firstOrFail();

        $this->patchJson("/api/students/{$createdStudent->id}", [
            'name' => 'Grace B. Hopper',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Grace B. Hopper')
            ->assertJsonPath('data.email', 'grace@example.test');

        $this->putJson("/api/students/{$createdStudent->id}", [
            ...$this->studentData(),
            'name' => 'Grace Brewster Hopper',
            'email' => 'grace@example.test',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Grace Brewster Hopper');

        $createdStudent->refresh();
        $this->assertSame('Grace Brewster Hopper', $createdStudent->name);

        $this->deleteJson("/api/students/{$createdStudent->id}")
            ->assertNoContent();

        $this->assertModelMissing($createdStudent);
    }

    public function test_student_api_rejects_duplicate_email_with_validation_errors(): void
    {
        Student::create($this->studentData());

        $this->postJson('/api/students', [
            ...$this->studentData(),
            'name' => 'Another Student',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('students', 1);
    }

    private function studentData(): array
    {
        return [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'phone' => '0123456789',
            'address' => 'London',
            'date_of_birth' => '1815-12-10',
        ];
    }
}
