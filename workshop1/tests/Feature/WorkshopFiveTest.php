<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopFiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_is_scoped_for_users_and_global_for_admins(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $ownedCourse = Course::factory()->create([
            'name' => 'Laravel Foundations',
            'user_id' => $owner->id,
        ]);
        Course::factory()->create([
            'name' => 'Laravel Advanced',
            'user_id' => $other->id,
        ]);

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', $ownedCourse->name);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_students_are_loaded_through_searchable_paginated_data_endpoint(): void
    {
        $user = User::factory()->create();
        Student::factory()->create(['name' => 'Target Learner']);

        Student::factory()->count(10)->create();

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('Target Learner')
            ->assertSee('student-table-body');

        $this->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'data');

        $this->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonCount(1, 'data');

        $this->getJson(route('students.data', ['search' => 'Target Learner']))
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.name', 'Target Learner');
    }
}
