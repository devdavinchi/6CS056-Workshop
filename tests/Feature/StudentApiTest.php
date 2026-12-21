<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('can list students via api', function () {
    Student::create([
        'name' => 'Alice Smith',
        'email' => 'alice@example.com',
        'phone' => '1234567890',
        'address' => '123 Main St',
        'date_of_birth' => '2000-01-15',
    ]);

    $this->getJson('/api/students')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonFragment([
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'date_of_birth' => '2000-01-15',
        ]);
});

test('can create a student via api', function () {
    $payload = [
        'name' => 'Bob Jones',
        'email' => 'bob@example.com',
        'phone' => '9876543210',
        'address' => '456 Elm St',
        'date_of_birth' => '2001-05-20',
    ];

    $this->postJson('/api/students', $payload)
        ->assertCreated()
        ->assertJsonPath('data.name', 'Bob Jones')
        ->assertJsonPath('data.email', 'bob@example.com')
        ->assertJsonPath('data.date_of_birth', '2001-05-20');

    $this->assertDatabaseHas('students', ['email' => 'bob@example.com']);
});

test('validates student creation payload via api', function () {
    $this->postJson('/api/students', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});

test('rejects duplicate student email via api', function () {
    Student::create([
        'name' => 'Existing',
        'email' => 'dup@example.com',
        'phone' => '1112223333',
    ]);

    $this->postJson('/api/students', [
        'name' => 'Another',
        'email' => 'dup@example.com',
        'phone' => '4445556666',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

test('can show a student via api', function () {
    $student = Student::create([
        'name' => 'Carol Lee',
        'email' => 'carol@example.com',
        'phone' => '5551234567',
    ]);

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $student->id)
        ->assertJsonPath('data.name', 'Carol Lee');
});

test('returns 404 for missing student via api', function () {
    $this->getJson('/api/students/99999')
        ->assertNotFound();
});

test('can update a student keeping the same email via api', function () {
    $student = Student::create([
        'name' => 'Dave',
        'email' => 'dave@example.com',
        'phone' => '1234567890',
    ]);

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'Dave Updated',
        'email' => 'dave@example.com',
        'phone' => '1234567890',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Dave Updated');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Dave Updated',
    ]);
});

test('can delete a student via api', function () {
    $student = Student::create([
        'name' => 'Eve',
        'email' => 'eve@example.com',
        'phone' => '1234567890',
    ]);

    $this->deleteJson("/api/students/{$student->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});
