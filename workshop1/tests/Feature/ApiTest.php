<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_api_crud(): void
    {
        $this->getJson('/api/students')->assertOk();

        $create = $this->postJson('/api/students', [
            'name' => 'Ada Lovelace',
            'email' => 'ada.api@example.com',
            'phone' => '555-0100',
            'address' => 'London',
            'date_of_birth' => '2000-01-15',
        ]);
        $create->assertCreated()->assertJsonPath('data.email', 'ada.api@example.com');

        $student = Student::firstOrFail();
        $this->getJson("/api/students/{$student->id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Ada Lovelace');

        $this->putJson("/api/students/{$student->id}", [
            'name' => 'Ada Byron',
            'email' => 'ada.api@example.com',
            'phone' => '555-0101',
            'address' => 'London',
            'date_of_birth' => '2000-01-15',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Ada Byron');

        $this->deleteJson("/api/students/{$student->id}")
            ->assertNoContent();
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_api_rejects_duplicate_email(): void
    {
        Student::factory()->create(['email' => 'duplicate.api@example.com']);

        $this->postJson('/api/students', [
            'name' => 'Duplicate',
            'email' => 'duplicate.api@example.com',
            'phone' => '555-0100',
            'address' => 'London',
            'date_of_birth' => '2000-01-15',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_course_api_crud(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson('/api/courses')->assertOk();

        $create = $this->postJson('/api/courses', [
            'name' => 'Laravel API',
            'description' => 'Build REST APIs.',
            'duration' => 12,
            'fee' => 499.50,
            'difficulty' => 'Intermediate',
            'is_active' => true,
        ]);
        $create->assertCreated()->assertJsonPath('data.name', 'Laravel API');

        $course = Course::firstOrFail();
        $this->getJson("/api/courses/{$course->id}")
            ->assertOk()
            ->assertJsonPath('data.difficulty', 'Intermediate');

        $this->patchJson("/api/courses/{$course->id}", [
            'duration' => 16,
            'is_active' => false,
        ])
            ->assertOk()
            ->assertJsonPath('data.duration', 16)
            ->assertJsonPath('data.is_active', false);

        $this->deleteJson("/api/courses/{$course->id}")
            ->assertNoContent();
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_missing_api_record_returns_not_found(): void
    {
        $this->getJson('/api/students/999999')->assertNotFound();
        $this->getJson('/api/courses/999999')->assertNotFound();
    }
}
