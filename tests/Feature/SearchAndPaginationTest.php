<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('course search returns only matching courses owned by the user', function () {
    $userA = User::factory()->create(['role' => 'user']);
    $userB = User::factory()->create(['role' => 'user']);

    $userA->courses()->create([
        'name' => 'Laravel Fundamentals',
        'duration' => 6,
        'fee' => 10000,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);
    $userA->courses()->create([
        'name' => 'React Basics',
        'duration' => 4,
        'fee' => 8000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);
    $userB->courses()->create([
        'name' => 'Laravel Advanced',
        'duration' => 8,
        'fee' => 15000,
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $this->actingAs($userA)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Fundamentals'])
        ->assertJsonMissing(['name' => 'Laravel Advanced'])
        ->assertJsonMissing(['name' => 'React Basics']);
});

test('admin can search across all users courses', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'user']);

    $user->courses()->create([
        'name' => 'Laravel APIs',
        'duration' => 5,
        'fee' => 9000,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel APIs']);
});

test('students index renders shell without embedding student rows', function () {
    $user = User::factory()->create();

    Student::create([
        'name' => 'Hidden Until Fetched',
        'email' => 'hidden@example.com',
        'phone' => '1234567890',
    ]);

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('student-table-body')
        ->assertSee('student-pagination')
        ->assertDontSee('Hidden Until Fetched');
});

test('students data endpoint paginates and searches students', function () {
    $user = User::factory()->create();

    for ($i = 1; $i <= 15; $i++) {
        Student::create([
            'name' => "Student {$i}",
            'email' => "student{$i}@example.com",
            'phone' => '1234567890',
        ]);
    }

    Student::create([
        'name' => 'John Target',
        'email' => 'john@example.com',
        'phone' => '9998887777',
    ]);

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 1]))
        ->assertOk()
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2);

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonCount(6, 'students')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'John', 'page' => 1]))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonFragment(['name' => 'John Target']);
});

test('search and data endpoints require authentication', function () {
    $this->getJson(route('courses.search'))->assertUnauthorized();
    $this->getJson(route('students.data'))->assertUnauthorized();
});
