<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WorkshopFourTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_hashes_password_and_assigns_user_role(): void
    {
        $this->post('/register', [
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin',
        ])
            ->assertSessionHasErrors('role');

        $this->post('/register', [
            'name' => 'Staff Member',
            'email' => 'staff@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])
            ->assertRedirect(route('courses.index'));

        $user = User::where('email', 'staff@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Password123', $user->password));
    }

    public function test_registration_validation_and_duplicate_email_are_rejected(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->post('/register', [
            'name' => 'Staff',
            'email' => 'taken@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])
            ->assertSessionHasErrors('email');
    }

    public function test_login_logout_and_invalid_login(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Password123')]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong',
        ])
            ->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ])
            ->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_courses_and_students_require_authentication(): void
    {
        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/courses/search')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));
        $this->get('/students/data')->assertRedirect(route('login'));
    }

    public function test_user_only_sees_and_manages_owned_courses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $owned = Course::factory()->create(['user_id' => $owner->id]);
        $otherCourse = Course::factory()->create(['user_id' => $other->id]);

        $this->actingAs($owner);
        $this->get('/courses')
            ->assertOk()
            ->assertSee($owned->name)
            ->assertDontSee($otherCourse->name);

        $this->get("/courses/{$otherCourse->id}")
            ->assertForbidden();
        $this->get("/courses/{$otherCourse->id}/edit")
            ->assertForbidden();
        $this->delete("/courses/{$otherCourse->id}")
            ->assertForbidden();
    }

    public function test_admin_can_manage_every_course_and_shared_students(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $owner->id]);
        $student = Student::factory()->create();

        $this->actingAs($admin);

        $this->get('/courses')->assertOk()->assertSee($course->name);
        $this->get("/courses/{$course->id}")->assertOk();
        $this->get("/courses/{$course->id}/edit")->assertOk();
        $this->delete("/courses/{$course->id}")->assertRedirect(route('courses.index'));

        $this->get('/students')->assertOk()->assertDontSee($student->name);
        $this->getJson('/students/data')
            ->assertOk()
            ->assertJsonPath('data.0.name', $student->name);
    }

    public function test_course_is_assigned_to_authenticated_creator(): void
    {
        $owner = User::factory()->create();

        $this->actingAs($owner)->post('/courses', [
            'name' => 'Owned Course',
            'description' => 'Course description',
            'duration' => 12,
            'fee' => 250,
            'difficulty' => 'Beginner',
            'is_active' => 1,
            'user_id' => 999999,
        ])
            ->assertRedirect(route('courses.index'));

        $course = Course::where('name', 'Owned Course')->firstOrFail();
        $this->assertSame($owner->id, $course->user_id);
    }
}
