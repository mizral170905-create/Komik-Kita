<?php

use App\Models\Comic;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('non-admins cannot access the admin panel', function () {
    $reader = User::factory()->create();
    $creator = User::factory()->creator()->create();

    $this->actingAs($reader)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($creator)->get(route('admin.dashboard'))->assertForbidden();
});

test('admins can view the admin dashboard with platform statistics', function () {
    $admin = User::factory()->admin()->create();
    $creator = User::factory()->creator()->create();
    Comic::factory()->count(2)->for($creator, 'creator')->create();
    Comic::factory()->draft()->for($creator, 'creator')->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Dashboard')
            ->where('stats.users', 2)
            ->where('stats.creators', 1)
            ->where('stats.comics', 3)
            ->where('stats.published', 2)
            ->has('users.data')
            ->has('comics.data')
            ->has('roles', 3));
});

test('admins can update a user role', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $user->username), [
            'role' => 'creator',
        ])
        ->assertRedirect();

    expect($user->fresh()->role->value)->toBe('creator');
});

test('admins cannot demote their own account', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $admin->username), [
            'role' => 'reader',
        ])
        ->assertStatus(422);

    expect($admin->fresh()->role->value)->toBe('admin');
});

test('admins can toggle a user account status', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.users.status', $user->username))
        ->assertRedirect();

    expect($user->fresh()->is_active)->toBeFalse();

    $this->actingAs($admin)
        ->patch(route('admin.users.status', $user->username))
        ->assertRedirect();

    expect($user->fresh()->is_active)->toBeTrue();
});

test('admins can toggle comic publication', function () {
    $admin = User::factory()->admin()->create();
    $comic = Comic::factory()->create(['is_published' => true]);

    $this->actingAs($admin)
        ->patch(route('admin.comics.publish', $comic->slug))
        ->assertRedirect();

    expect($comic->fresh()->is_published)->toBeFalse();

    $this->actingAs($admin)
        ->patch(route('admin.comics.publish', $comic->slug))
        ->assertRedirect();

    expect($comic->fresh()->is_published)->toBeTrue();
});
