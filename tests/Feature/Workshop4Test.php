<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4Test extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_default_user_and_logs_them_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Regular User',
            'email' => 'regular@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect(route('courses.index'));

        $user = User::where('email', 'regular@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_validation_rejects_invalid_data(): void
    {
        $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'Password123',
            'password_confirmation' => 'Different123',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_login_logout_and_protected_routes(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Password123'),
        ]);

        $this->get('/courses')->assertRedirect('/login');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ])->assertRedirect(route('courses.index'));

        $this->post('/logout')->assertRedirect('/');
        $this->get('/courses')->assertRedirect('/login');
    }

    public function test_normal_user_cannot_view_another_users_course(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->get(route('courses.show', $course))
            ->assertForbidden();
    }

    public function test_course_is_created_for_the_authenticated_owner(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/courses', [
            'name' => 'Laravel',
            'description' => 'Laravel course',
            'duration' => 30,
            'fee' => 100,
            'difficulty' => 'Medium',
            'is_active' => true,
            'user_id' => 999,
        ]);

        $course = Course::where('name', 'Laravel')->firstOrFail();

        $this->assertSame($user->id, $course->user_id);
        $this->assertNotSame(999, $course->user_id);
    }

    public function test_admin_can_manage_any_course(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = Course::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($admin)
            ->get(route('courses.edit', $course))
            ->assertOk();
    }
}
