<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_resource_routes_render_the_shared_layout_and_complete_crud(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Training Institute Management System')
            ->assertSee('No courses found.');

        $this->get(route('courses.create'))
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="difficulty"', false)
            ->assertSee('name="is_active"', false);

        $attributes = [
            'name' => 'Laravel Basics',
            'description' => 'A course description',
            'duration' => 4,
            'fee' => '125.50',
            'difficulty' => 'Easy',
            'is_active' => 1,
        ];

        $this->post(route('courses.store'), [
            ...$attributes,
            'user_id' => 999999,
        ])
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course Laravel Basics created successfully!');

        $course = Course::query()->where('name', $attributes['name'])->firstOrFail();

        $this->assertDatabaseHas('courses', $attributes);
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'user_id' => $user->id,
        ]);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Laravel Basics')
            ->assertSee('Training Institute Management System');

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('125.50');

        $this->get(route('courses.edit', $course))
            ->assertOk()
            ->assertSee('value="Laravel Basics"', false);

        $updatedAttributes = [
            ...$attributes,
            'name' => 'Laravel Advanced',
            'is_active' => 0,
        ];

        $this->put(route('courses.update', $course), $updatedAttributes)
            ->assertRedirect(route('courses.show', $course))
            ->assertSessionHas('success', 'Course updated successfully!');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Advanced',
            'is_active' => false,
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course deleted successfully!');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_validation_rejects_invalid_duration_fee_and_difficulty(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('courses.create'))
            ->followingRedirects()
            ->post(route('courses.store'), [
                'name' => 'Invalid Course',
                'duration' => 0,
                'fee' => -1,
                'difficulty' => 'Impossible',
            ])
            ->assertOk()
            ->assertSee('The duration field must be at least 1.')
            ->assertSee('The fee field must be at least 0.')
            ->assertSee('The selected difficulty is invalid.')
            ->assertSee('value="Invalid Course"', false);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_resource_binding_returns_not_found_for_missing_courses(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('courses.show', 999999))->assertNotFound();
    }

    public function test_course_search_matches_names_and_only_returns_courses_the_user_can_manage(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedCourse = $owner->courses()->create([
            'name' => 'Laravel Fundamentals',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
        ]);
        $otherUser->courses()->create([
            'name' => 'Laravel Advanced',
            'duration' => 6,
            'fee' => 150,
            'difficulty' => 'Medium',
        ]);
        $otherUser->courses()->create([
            'name' => 'PHP Basics',
            'duration' => 3,
            'fee' => 75,
            'difficulty' => 'Easy',
        ]);

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $ownedCourse->id);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_course_content_is_escaped_in_the_details_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $scriptTag = '<script>alert(1)</script>';
        $course = Course::create([
            'user_id' => $user->id,
            'name' => $scriptTag,
            'description' => $scriptTag,
            'duration' => 1,
            'fee' => '0.00',
            'difficulty' => 'Easy',
        ]);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee($scriptTag, false);
    }
}
