<?php

use App\Models\Comic;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('the creator directory lists creators and admins with published comics', function () {
    $creator = User::factory()->creator()->create(['name' => 'Rani Prameswari']);
    Comic::factory()->for($creator, 'creator')->count(2)->create();

    $admin = User::factory()->admin()->create(['name' => 'Admin KomikKita']);

    $reader = User::factory()->create(['name' => 'Pembaca Biasa']);

    $this->get(route('creators.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('creators/Index')
            ->has('creators.data', 2)
            ->where('creators.data.0.id', $creator->id)
            ->where('creators.data.0.published_comics_count', 2)
            ->where('creators.data.1.id', $admin->id)
            ->where('search', ''));
});

test('the creator directory can be searched by name or username', function () {
    $rani = User::factory()->creator()->create([
        'name' => 'Rani Prameswari',
        'username' => 'raniprames',
    ]);

    User::factory()->creator()->create(['name' => 'Bagas Adhitama']);

    $this->get(route('creators.index', ['search' => 'Rani']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('creators.data', 1)
            ->where('creators.data.0.id', $rani->id)
            ->where('search', 'Rani'));

    $this->get(route('creators.index', ['search' => 'raniprames']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('creators.data', 1)
            ->where('creators.data.0.id', $rani->id));
});
