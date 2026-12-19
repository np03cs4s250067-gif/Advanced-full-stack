<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_course_resource_renders_shared_pages_and_completes_crud(): void
    {
        $course = Course::factory()->create(['user_id' => $this->user->id]);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Students')
            ->assertSee('Courses')
            ->assertSee('Training Institute Management System');
        $this->get(route('courses.create'))->assertOk()->assertSee('Create Course');
        $this->get(route('courses.show', $course))->assertOk()->assertSee($course->name);
        $this->get(route('courses.edit', $course))->assertOk()->assertSee('Update Course');

        $this->post(route('courses.store'), [
            'name' => 'Web Design',
            'description' => 'Designing accessible websites',
            'duration' => 8,
            'fee' => 300,
            'difficulty' => 'Medium',
            'is_active' => '1',
        ])->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course Web Design created successfully!');

        $createdCourse = Course::query()->where('name', 'Web Design')->firstOrFail();
        $this->assertModelExists($createdCourse);

        $this->put(route('courses.update', $createdCourse), [
            'name' => 'Advanced Web Design',
            'description' => 'Advanced accessible website design',
            'duration' => 12,
            'fee' => 450,
            'difficulty' => 'Hard',
            'is_active' => '0',
        ])->assertRedirect(route('courses.show', $createdCourse))
            ->assertSessionHas('success', 'Course updated successfully!');

        $createdCourse->refresh();
        $this->assertSame('Advanced Web Design', $createdCourse->name);
        $this->assertSame('450.00', $createdCourse->fee);
        $this->assertFalse($createdCourse->is_active);

        $this->delete(route('courses.destroy', $createdCourse))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course deleted successfully!');
        $this->assertModelMissing($createdCourse);
    }

    public function test_course_creation_rejects_missing_required_fields(): void
    {
        $this->post(route('courses.store'), [])
            ->assertInvalid(['name', 'duration', 'fee', 'difficulty']);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_missing_course_returns_not_found(): void
    {
        $this->get(route('courses.show', 9999))->assertNotFound();
    }
}
