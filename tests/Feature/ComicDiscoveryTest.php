<?php

use App\Models\Chapter;
use App\Models\Comic;
use App\Models\ReadingHistory;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('the catalog only lists published comics', function () {
    $published = Comic::factory()->create(['title' => 'Langit Kota']);
    Comic::factory()->draft()->create(['title' => 'Komik Rahasia']);

    $this->get(route('comics.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('comics/Index')
            ->has('comics.data', 1)
            ->where('comics.data.0.id', $published->id)
            ->where('comics.data.0.title', 'Langit Kota'));
});

test('the catalog can be filtered by search and category', function () {
    $fantasy = Comic::factory()->create(['title' => 'Sekolah Sihir Malam']);
    Comic::factory()->create(['title' => 'Pedang Senja']);

    $this->get(route('comics.index', ['search' => 'Sihir']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('comics.data', 1)
            ->where('comics.data.0.id', $fantasy->id));

    $this->get(route('comics.index', ['category' => $fantasy->category->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('comics.data', 1)
            ->where('comics.data.0.id', $fantasy->id));
});

test('draft comics are not publicly accessible', function () {
    $draft = Comic::factory()->draft()->create();

    $this->get(route('comics.show', $draft->slug))->assertNotFound();
});

test('published chapter pages can be read and history is recorded', function () {
    $reader = User::factory()->create();
    $comic = Comic::factory()->create();
    $chapter = Chapter::factory()->for($comic)->create(['number' => 1]);

    $this->actingAs($reader)
        ->get(route('reader.show', ['comic' => $comic->slug, 'chapter' => $chapter->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('read/Show')
            ->where('chapter.id', $chapter->id)
            ->where('comic.slug', $comic->slug));

    expect(ReadingHistory::query()
        ->where('user_id', $reader->id)
        ->where('comic_id', $comic->id)
        ->where('chapter_id', $chapter->id)
        ->exists())->toBeTrue();
});

test('guests must log in before reading a chapter', function () {
    $comic = Comic::factory()->create();
    $chapter = Chapter::factory()->for($comic)->create();

    $this->get(route('reader.show', ['comic' => $comic->slug, 'chapter' => $chapter->id]))
        ->assertRedirect(route('login'));
});

test('draft chapters cannot be read', function () {
    $reader = User::factory()->create();
    $comic = Comic::factory()->create();
    $chapter = Chapter::factory()->for($comic)->create(['is_published' => false]);

    $this->actingAs($reader)
        ->get(route('reader.show', ['comic' => $comic->slug, 'chapter' => $chapter->id]))
        ->assertNotFound();
});

test('reading progress is stored for the authenticated user', function () {
    $reader = User::factory()->create();
    $comic = Comic::factory()->create();
    $chapter = Chapter::factory()->for($comic)->create();

    $this->actingAs($reader)
        ->post(route('reader.progress', ['comic' => $comic->slug, 'chapter' => $chapter->id]), [
            'last_page' => 5,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('reading_histories', [
        'user_id' => $reader->id,
        'comic_id' => $comic->id,
        'chapter_id' => $chapter->id,
        'last_page' => 5,
    ]);
});
