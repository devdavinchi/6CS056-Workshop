<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('user can register successfully and receives default user role with hashed password', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticated();

    $user = User::where('email', 'jane@example.com')->firstOrFail();
    expect($user->role)->toBe('user');
    expect($user->password)->not->toBe('Password123!');
    expect(Hash::check('Password123!', $user->password))->toBeTrue();
});

test('registration validates required fields, email format, uniqueness, and password confirmation', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->post(route('register.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'password' => 'short',
        'password_confirmation' => 'mismatch',
    ])->assertSessionHasErrors(['name', 'email', 'password']);

    $this->post(route('register.store'), [
        'name' => 'Duplicate',
        'email' => 'taken@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertSessionHasErrors(['email']);
});

test('user can log in with valid credentials and session is regenerated', function () {
    $user = User::factory()->create([
        'email' => 'member@example.com',
        'password' => 'Secret123!',
        'role' => 'user',
    ]);

    $this->startSession();
    $oldSessionId = session()->getId();

    $response = $this->post(route('login.attempt'), [
        'email' => 'member@example.com',
        'password' => 'Secret123!',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($oldSessionId);
});

test('invalid login credentials are rejected with generic error', function () {
    User::factory()->create([
        'email' => 'member@example.com',
        'password' => 'Secret123!',
    ]);

    $this->post(route('login.attempt'), [
        'email' => 'member@example.com',
        'password' => 'WrongPass!',
    ])
        ->assertSessionHasErrors(['email'])
        ->assertSessionMissing('errors.password');

    $this->assertGuest();
});

test('unauthenticated users cannot access courses or students routes', function () {
    $this->get(route('courses.index'))->assertRedirect(route('login'));
    $this->get(route('courses.create'))->assertRedirect(route('login'));
    $this->get(route('students.index'))->assertRedirect(route('login'));
    $this->get(route('students.create'))->assertRedirect(route('login'));
});

test('authenticated user can log out and protected pages are no longer accessible', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
    $this->get(route('courses.index'))->assertRedirect(route('login'));
});

test('creating a course sets owner to authenticated user and ignores spoofed user_id', function () {
    $userA = User::factory()->create(['role' => 'user']);
    $userB = User::factory()->create(['role' => 'user']);

    $this->actingAs($userA)->post(route('courses.store'), [
        'name' => 'Owned Course',
        'description' => 'Test course',
        'duration' => 6,
        'fee' => 5000,
        'difficulty' => 'Easy',
        'is_active' => 1,
        'user_id' => $userB->id,
    ])->assertRedirect(route('courses.index'));

    $course = Course::where('name', 'Owned Course')->firstOrFail();
    expect($course->user_id)->toBe($userA->id);
});

test('regular user only sees and can manage their own courses', function () {
    $userA = User::factory()->create(['role' => 'user']);
    $userB = User::factory()->create(['role' => 'user']);

    $courseA = $userA->courses()->create([
        'name' => 'Course A',
        'duration' => 4,
        'fee' => 1000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $courseB = $userB->courses()->create([
        'name' => 'Course B',
        'duration' => 5,
        'fee' => 2000,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->actingAs($userA)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Course A')
        ->assertDontSee('Course B');

    $this->actingAs($userA)->get(route('courses.show', $courseA))->assertOk();
    $this->actingAs($userA)->get(route('courses.show', $courseB))->assertForbidden();
    $this->actingAs($userA)->get(route('courses.edit', $courseB))->assertForbidden();
    $this->actingAs($userA)->put(route('courses.update', $courseB), [
        'name' => 'Hacked',
        'duration' => 1,
        'fee' => 10,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ])->assertForbidden();
    $this->actingAs($userA)->delete(route('courses.destroy', $courseB))->assertForbidden();
});

test('admin can view and manage courses belonging to any user', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'user']);

    $course = $user->courses()->create([
        'name' => 'User Course',
        'duration' => 4,
        'fee' => 1000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('User Course');

    $this->actingAs($admin)->get(route('courses.show', $course))->assertOk();
    $this->actingAs($admin)->get(route('courses.edit', $course))->assertOk();
    $this->actingAs($admin)->put(route('courses.update', $course), [
        'name' => 'Admin Updated Course',
        'duration' => 6,
        'fee' => 2500,
        'difficulty' => 'Hard',
        'is_active' => 1,
    ])->assertRedirect(route('courses.show', $course));

    $this->actingAs($admin)->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('students are shared across authenticated users', function () {
    $userA = User::factory()->create(['role' => 'user']);
    $userB = User::factory()->create(['role' => 'user']);

    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'shared@example.com',
        'phone' => '1234567890',
    ]);

    $this->actingAs($userA)->getJson(route('students.data'))->assertOk()->assertSee('Shared Student');
    $this->actingAs($userB)->get(route('students.show', $student))->assertOk()->assertSee('Shared Student');
});

test('admin seeder creates admin user idempotently with hashed password', function () {
    $this->seed(AdminSeeder::class);
    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    expect($admin->role)->toBe('admin');
    expect(Hash::check('Admin@123', $admin->password))->toBeTrue();
    expect(User::where('email', 'admin@example.com')->count())->toBe(1);
});
