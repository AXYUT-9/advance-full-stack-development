<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingInstituteTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud_routes_work(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('students.index'))->assertOk();

        $this->post(route('students.store'), [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'phone' => '555-0100',
            'address' => 'London',
            'date_of_birth' => '2000-01-15',
        ])->assertRedirect(route('students.index'));

        $student = Student::firstOrFail();
        $this->get(route('students.show', $student))->assertOk();
        $this->get(route('students.edit', $student))->assertOk();

        $this->put(route('students.update', $student), [
            'name' => 'Ada Byron',
            'email' => 'ada@example.com',
            'phone' => '555-0101',
            'address' => 'London',
            'date_of_birth' => '2000-01-15',
        ])->assertRedirect(route('students.index'));

        $this->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['email' => 'ada@example.com']);
    }

    public function test_duplicate_student_email_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        Student::create([
            'name' => 'First Student',
            'email' => 'duplicate@example.com',
            'phone' => '555-0100',
            'address' => 'Test address',
            'date_of_birth' => '2000-01-15',
        ]);

        $this->post(route('students.store'), [
            'name' => 'Second Student',
            'email' => 'duplicate@example.com',
            'phone' => '555-0101',
            'address' => 'Test address',
            'date_of_birth' => '2001-01-15',
        ])
            ->assertSessionHasErrors('email');
    }

    public function test_course_crud_routes_work(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('courses.index'))->assertOk();

        $this->post(route('courses.store'), [
            'name' => 'Laravel Basics',
            'description' => 'Learn Laravel.',
            'duration' => 12,
            'fee' => 499.50,
            'difficulty' => 'Beginner',
            'is_active' => 1,
        ])->assertRedirect(route('courses.index'));

        $course = Course::firstOrFail();
        $this->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['name' => 'Laravel Basics']);
    }
}
