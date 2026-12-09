<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_authentication_owner_isolation_and_logout(): void
    {
        $this->post('/register', [
            'name' => 'Workshop User',
            'email' => 'workshop@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('courses.index'));

        $user = User::where('email', 'workshop@example.test')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Password123!', $user->password));
        $this->assertDatabaseHas('students', [
            'user_id' => $user->id,
            'name' => 'Workshop User',
            'email' => 'workshop@example.test',
        ]);

        $course = $user->courses()->create([
            'name' => 'Owned Course',
            'duration' => 2,
            'fee' => 100,
            'difficulty' => 'Easy',
        ]);

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'user_id' => $user->id,
        ]);

        $otherUser = User::factory()->create();
        $this->actingAs($otherUser)
            ->get(route('courses.show', $course))
            ->assertForbidden();

        $this->post('/logout')
            ->assertRedirect(route('home'));

        $this->get(route('courses.index'))->assertRedirect(route('login'));
    }

    public function test_registration_links_an_existing_student_record_by_email(): void
    {
        $student = Student::create([
            'name' => 'Existing Student',
            'email' => 'existing-student@example.test',
        ]);

        $this->post('/register', [
            'name' => 'Registered Student',
            'email' => 'existing-student@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('courses.index'));

        $user = User::where('email', 'existing-student@example.test')->firstOrFail();

        $this->assertDatabaseCount('students', 1);
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'user_id' => $user->id,
            'name' => 'Registered Student',
        ]);
    }

    public function test_admin_can_view_another_users_course(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $course = $owner->courses()->create([
            'name' => 'Admin Visible',
            'duration' => 3,
            'fee' => 150,
            'difficulty' => 'Medium',
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Admin Visible');

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Admin Visible');
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), [
            'name' => 'Updated by admin',
            'duration' => 3,
            'fee' => 150,
            'difficulty' => 'Medium',
        ])->assertRedirect(route('courses.show', $course));

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_protected_routes_redirect_guests_and_login_rejects_invalid_credentials(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));

        $this->from(route('login'))
            ->post('/login', [
                'email' => 'missing@example.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }

    public function test_students_only_see_and_manage_their_own_student_record_while_admin_sees_all(): void
    {
        $firstStudent = User::factory()->create();
        $firstRecord = $firstStudent->students()->create([
            'name' => 'First Student',
            'email' => 'first-student@example.test',
        ]);
        $secondStudent = User::factory()->create();
        $secondRecord = $secondStudent->students()->create([
            'name' => 'Second Student',
            'email' => 'second-student@example.test',
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('First Student')
            ->assertDontSee('Second Student');

        $this->actingAs($firstStudent)
            ->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('First Student')
            ->assertDontSee('Second Student');

        $this->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.name', 'First Student');

        $this->actingAs($admin)
            ->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonCount(2, 'students');

        $this->actingAs($firstStudent)
            ->get(route('students.show', $secondRecord))
            ->assertForbidden();

        $this->getJson(route('api.students.index'))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.email', 'first-student@example.test');
        $this->getJson(route('api.students.show', $secondRecord))
            ->assertForbidden();

        $otherCourse = $secondStudent->courses()->create([
            'name' => 'Second User Course',
            'duration' => 3,
            'fee' => 150,
            'difficulty' => 'Medium',
        ]);
        $this->getJson(route('api.courses.show', $otherCourse))
            ->assertForbidden();

        $this->put(route('students.update', $secondRecord), [
            'name' => 'Changed by another student',
            'email' => 'second-student@example.test',
        ])->assertForbidden();

        $this->actingAs($admin)
            ->put(route('students.update', $secondRecord), [
                'name' => 'Updated by admin',
                'email' => 'second-student@example.test',
            ])
            ->assertRedirect(route('students.show', $secondRecord));

        $this->assertDatabaseHas('students', [
            'id' => $secondRecord->id,
            'name' => 'Updated by admin',
        ]);
    }

    public function test_api_routes_require_authentication(): void
    {
        $this->getJson(route('api.students.index'))->assertUnauthorized();
        $this->getJson(route('api.courses.index'))->assertUnauthorized();
    }
}
