<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_student_resource_uses_shared_layout_and_completes_crud(): void
    {
        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('Students')
            ->assertSee('Courses')
            ->assertSee('Training Institute Management System');
        $this->get(route('students.create'))->assertOk()->assertSee('Create Student');

        $this->post(route('students.store'), $this->studentData())
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student Ada Lovelace created successfully!');

        $student = Student::query()->where('email', 'ada@example.test')->firstOrFail();
        $this->assertModelExists($student);
        $this->get(route('students.show', $student))->assertOk()->assertSee('Ada Lovelace');
        $this->get(route('students.edit', $student))->assertOk()->assertSee('Edit Student');

        $this->put(route('students.update', $student), [
            ...$this->studentData(),
            'name' => 'Ada Byron',
        ])->assertRedirect(route('students.show', $student))
            ->assertSessionHas('success', 'Student updated successfully!');

        $student->refresh();
        $this->assertSame('Ada Byron', $student->name);
        $this->assertSame('ada@example.test', $student->email);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student deleted successfully!');
        $this->assertModelMissing($student);
    }

    public function test_student_creation_rejects_a_duplicate_email(): void
    {
        Student::create($this->studentData());

        $this->post(route('students.store'), [
            ...$this->studentData(),
            'name' => 'Another Student',
        ])->assertInvalid(['email' => 'The email has already been taken.']);

        $this->assertDatabaseCount('students', 1);
    }

    public function test_missing_student_returns_not_found(): void
    {
        $this->get(route('students.show', 9999))->assertNotFound();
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
