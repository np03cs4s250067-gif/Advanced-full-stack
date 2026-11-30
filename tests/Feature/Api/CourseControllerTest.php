<?php

namespace Tests\Feature\Api;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_api_supports_crud_and_returns_course_resources(): void
    {
        $existingCourse = Course::factory()->create([
            'name' => 'Web Design',
            'difficulty' => 'Easy',
        ]);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Web Design');

        $this->getJson("/api/courses/{$existingCourse->id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Web Design')
            ->assertJsonPath('data.difficulty', 'Easy');

        $this->postJson('/api/courses', $this->courseData())
            ->assertCreated()
            ->assertJsonPath('data.name', 'Web Development');

        $createdCourse = Course::query()
            ->where('name', 'Web Development')
            ->firstOrFail();

        $this->patchJson("/api/courses/{$createdCourse->id}", [
            'name' => 'Web Engineering',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Web Engineering')
            ->assertJsonPath('data.duration', 12);

        $this->putJson("/api/courses/{$createdCourse->id}", [
            ...$this->courseData(),
            'name' => 'Advanced Web Development',
            'difficulty' => 'Hard',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Advanced Web Development')
            ->assertJsonPath('data.difficulty', 'Hard');

        $createdCourse->refresh();
        $this->assertSame('Advanced Web Development', $createdCourse->name);

        $this->deleteJson("/api/courses/{$createdCourse->id}")
            ->assertNoContent();

        $this->assertModelMissing($createdCourse);
    }

    public function test_course_api_rejects_invalid_course_data(): void
    {
        $this->postJson('/api/courses', [
            ...$this->courseData(),
            'duration' => 0,
            'difficulty' => 'Expert',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['duration', 'difficulty']);

        $this->assertDatabaseCount('courses', 0);
    }

    private function courseData(): array
    {
        return [
            'name' => 'Web Development',
            'description' => 'Building web applications',
            'duration' => 12,
            'fee' => 450,
            'difficulty' => 'Medium',
            'is_active' => true,
        ];
    }
}
