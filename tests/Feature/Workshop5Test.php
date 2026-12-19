<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Workshop5Test extends TestCase
{
    use RefreshDatabase;

    public function test_course_page_renders_search_input_and_csrf_meta(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create([
            'user_id' => $user->id,
            'name' => 'Laravel Fundamentals',
        ]);

        $this->actingAs($user)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('id="course-search"', false)
            ->assertSee('id="course-results"', false)
            ->assertSee('meta name="csrf-token"', false)
            ->assertSee($course->name);
    }

    public function test_course_search_returns_matching_courses_and_clearing_returns_all(): void
    {
        $user = User::factory()->create();
        Course::factory()->create(['user_id' => $user->id, 'name' => 'Laravel Mastery']);
        Course::factory()->create(['user_id' => $user->id, 'name' => 'React Basics']);

        $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Mastery'])
            ->assertJsonMissing(['name' => 'React Basics']);

        $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => 'NonExistent']))
            ->assertOk()
            ->assertExactJson([]);

        $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => '']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_normal_user_cannot_search_another_users_courses_and_admin_can_search_all(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        Course::factory()->create(['user_id' => $owner->id, 'name' => 'Laravel Owner Course']);
        Course::factory()->create(['user_id' => $other->id, 'name' => 'Laravel Other Course']);

        $this->actingAs($other)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Other Course'])
            ->assertJsonMissing(['name' => 'Laravel Owner Course']);

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['name' => 'Laravel Owner Course'])
            ->assertJsonFragment(['name' => 'Laravel Other Course']);
    }

    public function test_guest_cannot_access_search_or_student_data_endpoints(): void
    {
        $this->getJson(route('courses.search'))->assertUnauthorized();
        $this->getJson(route('students.data'))->assertUnauthorized();
    }

    public function test_student_index_loads_view_without_querying_students(): void
    {
        $user = User::factory()->create();
        Student::create([
            'name' => 'Hidden Until Fetch',
            'email' => 'hidden@example.test',
            'phone' => '9800000000',
        ]);

        DB::enableQueryLog();
        DB::flushQueryLog();

        $response = $this->actingAs($user)->get(route('students.index'));

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $studentQueries = array_filter($queries, fn ($q) => str_contains(strtolower($q['query']), 'from "students"') || str_contains(strtolower($q['query']), 'from `students`'));

        $this->assertCount(0, $studentQueries);

        $response->assertOk()
            ->assertSee('id="student-search"', false)
            ->assertSee('id="student-table-body"', false)
            ->assertSee('id="student-pagination"', false)
            ->assertSee('id="student-previous"', false)
            ->assertSee('id="student-next"', false)
            ->assertSee('id="student-page"', false)
            ->assertDontSee('Hidden Until Fetch');
    }

    public function test_student_data_endpoint_paginates_and_searches_students(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 23; $i++) {
            Student::create([
                'name' => $i <= 12 ? "John Student {$i}" : "Alice Student {$i}",
                'email' => "student{$i}@example.test",
                'phone' => '98000000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(10, 'students');

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 3]))
            ->assertOk()
            ->assertJsonPath('current_page', 3)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(3, 'students');

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'John', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students');

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'John', 'page' => 2]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(2, 'students');

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'NoSuchStudent', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(0, 'students');
    }
}
