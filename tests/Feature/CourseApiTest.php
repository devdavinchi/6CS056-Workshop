<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('can list courses via api', function () {
    Course::create([
        'name' => 'Laravel Fundamentals',
        'description' => 'Learn Laravel',
        'duration' => 8,
        'fee' => 15000.00,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonFragment([
            'name' => 'Laravel Fundamentals',
            'difficulty' => 'Medium',
        ]);
});

test('can create a course via api', function () {
    $payload = [
        'name' => 'PHP Mastery',
        'description' => 'Deep dive into PHP',
        'duration' => 6,
        'fee' => 12000.50,
        'difficulty' => 'Hard',
        'is_active' => true,
    ];

    $this->postJson('/api/courses', $payload)
        ->assertCreated()
        ->assertJsonPath('data.name', 'PHP Mastery')
        ->assertJsonPath('data.duration', 6)
        ->assertJsonPath('data.difficulty', 'Hard');

    $this->assertDatabaseHas('courses', ['name' => 'PHP Mastery']);
});

test('validates course creation payload via api', function () {
    $this->postJson('/api/courses', [
        'duration' => 0,
        'fee' => -5,
        'difficulty' => 'Impossible',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
});

test('can show a course via api', function () {
    $course = Course::create([
        'name' => 'SQL Basics',
        'description' => null,
        'duration' => 4,
        'fee' => 5000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $course->id)
        ->assertJsonPath('data.name', 'SQL Basics');
});

test('returns 404 for missing course via api', function () {
    $this->getJson('/api/courses/99999')
        ->assertNotFound();
});

test('can update a course via api', function () {
    $course = Course::create([
        'name' => 'Old Course',
        'description' => 'Old desc',
        'duration' => 4,
        'fee' => 3000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Updated Course',
        'description' => 'New desc',
        'duration' => 10,
        'fee' => 8000,
        'difficulty' => 'Hard',
        'is_active' => false,
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Course')
        ->assertJsonPath('data.is_active', false);

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Updated Course',
        'is_active' => false,
    ]);
});

test('can delete a course via api', function () {
    $course = Course::create([
        'name' => 'Delete Me',
        'duration' => 2,
        'fee' => 1000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->deleteJson("/api/courses/{$course->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});
