<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest auth pages render with tailwind layout and classes', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('bg-gray-900')
        ->assertSee('max-w-md')
        ->assertSee('bg-blue-600');

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('bg-gray-900')
        ->assertSee('max-w-md')
        ->assertSee('bg-blue-600');
});

test('authenticated course and student pages render with responsive tailwind classes', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('overflow-x-auto')
        ->assertSee('min-w-[600px]')
        ->assertSee('course-search');

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('overflow-x-auto')
        ->assertSee('min-w-[600px]')
        ->assertSee('student-pagination');
});
