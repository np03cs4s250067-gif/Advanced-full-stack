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

    public function test_registration_rejects_a_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->post('/register', [
            'name' => 'Duplicate User',
            'email' => 'existing@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertSessionHasErrors(['email']);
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

    public function test_login_rejects_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Password123'),
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'WrongPassword123',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors(['email']);
    }

    public function test_login_regenerates_the_session(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Password123'),
        ]);

        $this->withSession(['session_marker' => 'before-login']);
        $previousSessionId = session()->getId();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, session()->getId());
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

    public function test_normal_user_cannot_edit_update_or_delete_another_users_course(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->get(route('courses.edit', $course))
            ->assertForbidden();

        $this->actingAs($other)
            ->put(route('courses.update', $course), [
                'name' => 'Changed Name',
                'description' => 'Changed description',
                'duration' => 30,
                'fee' => 100,
                'difficulty' => 'Hard',
                'is_active' => true,
            ])
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('courses.destroy', $course))
            ->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id]);
        $this->assertNotSame('Changed Name', $course->fresh()->name);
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

        $this->actingAs($admin)
            ->put(route('courses.update', $course), [
                'name' => 'Admin Updated',
                'description' => 'Updated by admin',
                'duration' => 45,
                'fee' => 250,
                'difficulty' => 'Hard',
                'is_active' => true,
            ])
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Admin Updated',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
