<?php

use App\Models\Category;
use App\Models\Chapter;
use App\Models\Comic;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('readers cannot access the creator studio', function () {
    $reader = User::factory()->create();

    $this->actingAs($reader)->get(route('creator.dashboard'))->assertForbidden();
    $this->actingAs($reader)->get(route('creator.comics.index'))->assertForbidden();
});

test('creators can open the comic edit page using the slug', function () {
    $creator = User::factory()->creator()->create();
    $comic = Comic::factory()->for($creator, 'creator')->create([
        'slug' => 'edit-page-by-slug',
    ]);

    $this->actingAs($creator)
        ->get(route('creator.comics.edit', $comic->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('creator/comics/Edit')
            ->where('comic.slug', 'edit-page-by-slug'));
});

test('creators can create a comic with a cover and genres', function () {
    Storage::fake('public');

    $creator = User::factory()->creator()->create();
    $category = Category::factory()->create();
    $genre = Genre::factory()->create();

    $this->actingAs($creator)
        ->post(route('creator.comics.store'), [
            'title' => 'Senja di Ujung Kota',
            'synopsis' => 'Cerita tentang kota yang tidak pernah tidur.',
            'category_id' => $category->id,
            'genres' => [$genre->id],
            'status' => 'ongoing',
            'is_published' => true,
            'cover' => UploadedFile::fake()->image('cover.jpg', 600, 900),
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $comic = Comic::query()->where('title', 'Senja di Ujung Kota')->firstOrFail();

    expect($comic->user_id)->toBe($creator->id)
        ->and($comic->slug)->toBe('senja-di-ujung-kota')
        ->and($comic->is_published)->toBeTrue()
        ->and($comic->genres)->toHaveCount(1);

    Storage::disk('public')->assertExists($comic->cover_path);
});

test('creators can create a comic with a first chapter that has multiple photos', function () {
    Storage::fake('public');

    $creator = User::factory()->creator()->create();

    $this->actingAs($creator)
        ->post(route('creator.comics.store'), [
            'title' => 'Hutan yang Bersuara',
            'synopsis' => 'Petualangan di hutan yang setiap malam berubah.',
            'status' => 'ongoing',
            'is_published' => true,
            'first_chapter_title' => 'Jejak Pertama',
            'first_chapter_is_published' => true,
            'pages' => [
                UploadedFile::fake()->image('halaman-1.jpg', 800, 1200),
                UploadedFile::fake()->image('halaman-2.png', 800, 1200),
            ],
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $comic = Comic::query()->where('title', 'Hutan yang Bersuara')->firstOrFail();
    $chapter = $comic->chapters()->firstOrFail();

    expect($comic->chapters)->toHaveCount(1)
        ->and($chapter->number)->toBe(1)
        ->and($chapter->title)->toBe('Jejak Pertama')
        ->and($chapter->is_published)->toBeTrue()
        ->and($chapter->pages)->toHaveCount(2)
        ->and($chapter->pages->pluck('page_number')->all())->toBe([1, 2]);

    foreach ($chapter->pages as $page) {
        Storage::disk('public')->assertExists($page->image_path);
    }
});

test('creators cannot manage another creators comic', function () {
    $owner = User::factory()->creator()->create();
    $other = User::factory()->creator()->create();
    $comic = Comic::factory()->for($owner, 'creator')->create();

    $this->actingAs($other)
        ->patch(route('creator.comics.update', $comic->slug), [
            'title' => 'Diambil alih',
            'synopsis' => 'Tidak boleh.',
            'status' => 'ongoing',
        ])
        ->assertForbidden();

    $this->actingAs($other)
        ->delete(route('creator.comics.destroy', $comic->slug))
        ->assertForbidden();
});

test('creators can add a chapter with uploaded pages', function () {
    Storage::fake('public');

    $creator = User::factory()->creator()->create();
    $comic = Comic::factory()->for($creator, 'creator')->create();

    $this->actingAs($creator)
        ->post(route('creator.chapters.store', $comic->slug), [
            'title' => 'Awal yang baru',
            'number' => 1,
            'is_published' => true,
            'pages' => [
                UploadedFile::fake()->image('page-1.jpg', 800, 1200),
                UploadedFile::fake()->image('page-2.jpg', 800, 1200),
            ],
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $chapter = $comic->chapters()->where('number', 1)->firstOrFail();

    expect($chapter->title)->toBe('Awal yang baru')
        ->and($chapter->is_published)->toBeTrue()
        ->and($chapter->pages)->toHaveCount(2);

    foreach ($chapter->pages as $page) {
        Storage::disk('public')->assertExists($page->image_path);
    }
});

test('duplicate chapter numbers are rejected', function () {
    $creator = User::factory()->creator()->create();
    $comic = Comic::factory()->for($creator, 'creator')->create();
    Chapter::factory()->for($comic)->create(['number' => 1]);

    $this->actingAs($creator)
        ->post(route('creator.chapters.store', $comic->slug), [
            'title' => 'Chapter duplikat',
            'number' => 1,
            'is_published' => true,
        ])
        ->assertStatus(422);

    expect($comic->chapters()->count())->toBe(1);
});

test('creators can update and delete their own comic', function () {
    $creator = User::factory()->creator()->create();
    $comic = Comic::factory()->for($creator, 'creator')->create();

    $this->actingAs($creator)
        ->patch(route('creator.comics.update', $comic->slug), [
            'title' => 'Judul Baru',
            'synopsis' => 'Sinopsis baru.',
            'status' => 'completed',
            'is_published' => true,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $comic->refresh();

    expect($comic->title)->toBe('Judul Baru')
        ->and($comic->slug)->toBe('judul-baru')
        ->and($comic->status->value)->toBe('completed');

    $this->actingAs($creator)
        ->delete(route('creator.comics.destroy', $comic->slug))
        ->assertRedirect(route('creator.comics.index'));

    $this->assertDatabaseMissing('comics', ['id' => $comic->id]);
});
