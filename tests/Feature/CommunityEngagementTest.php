<?php

use App\Models\Bookmark;
use App\Models\Comic;
use App\Models\Comment;
use App\Models\CommunityPost;
use App\Models\Follow;
use App\Models\Like;
use App\Models\User;

test('guests are redirected when trying to comment', function () {
    $comic = Comic::factory()->create();

    $this->post(route('comments.store', $comic->slug), [
        'body' => 'Komentar tamu',
    ])->assertRedirect(route('login'));
});

test('authenticated users can comment on a comic', function () {
    $creator = User::factory()->creator()->create();
    $comic = Comic::factory()->for($creator, 'creator')->create();
    $reader = User::factory()->create();

    $this->actingAs($reader)
        ->post(route('comments.store', $comic->slug), [
            'body' => 'Ceritanya sangat menarik!',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('comments', [
        'user_id' => $reader->id,
        'comic_id' => $comic->id,
        'body' => 'Ceritanya sangat menarik!',
    ]);

    expect($comic->fresh()->comments_count)->toBe(1)
        ->and($creator->notifications()->count())->toBe(1);
});

test('users can only delete their own comments unless they are admins', function () {
    $comic = Comic::factory()->create();
    $author = User::factory()->create();
    $other = User::factory()->create();
    $comment = Comment::factory()->for($comic)->for($author)->create();

    $this->actingAs($other)
        ->delete(route('comments.destroy', $comment))
        ->assertForbidden();

    $this->actingAs($author)
        ->delete(route('comments.destroy', $comment))
        ->assertRedirect();

    $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
});

test('liking a comic toggles the like and counter', function () {
    $creator = User::factory()->creator()->create();
    $comic = Comic::factory()->for($creator, 'creator')->create();
    $reader = User::factory()->create();

    $this->actingAs($reader)
        ->post(route('likes.comic', $comic->slug))
        ->assertRedirect();

    expect($comic->fresh()->likes_count)->toBe(1)
        ->and(Like::query()->where('user_id', $reader->id)->count())->toBe(1)
        ->and($creator->notifications()->count())->toBe(1);

    $this->actingAs($reader)
        ->post(route('likes.comic', $comic->slug))
        ->assertRedirect();

    expect($comic->fresh()->likes_count)->toBe(0)
        ->and(Like::query()->where('user_id', $reader->id)->count())->toBe(0);
});

test('bookmarking a comic adds and removes it from the library', function () {
    $comic = Comic::factory()->create();
    $reader = User::factory()->create();

    $this->actingAs($reader)
        ->post(route('bookmarks.toggle', $comic->slug))
        ->assertRedirect();

    expect(Bookmark::query()->where('user_id', $reader->id)->count())->toBe(1)
        ->and($comic->fresh()->bookmarks_count)->toBe(1);

    $this->actingAs($reader)->get(route('library.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('library/Index')
            ->has('bookmarks.data', 1));

    $this->actingAs($reader)
        ->post(route('bookmarks.toggle', $comic->slug))
        ->assertRedirect();

    expect(Bookmark::query()->where('user_id', $reader->id)->count())->toBe(0);
});

test('users can follow and unfollow a creator', function () {
    $creator = User::factory()->creator()->create();
    $reader = User::factory()->create();

    $this->actingAs($reader)
        ->post(route('follows.toggle', $creator->username))
        ->assertRedirect();

    expect(Follow::query()->where('follower_id', $reader->id)->where('following_id', $creator->id)->exists())->toBeTrue()
        ->and($creator->notifications()->count())->toBe(1);

    $this->actingAs($reader)
        ->post(route('follows.toggle', $creator->username))
        ->assertRedirect();

    expect(Follow::query()->where('follower_id', $reader->id)->count())->toBe(0);
});

test('users cannot follow themselves', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('follows.toggle', $user->username))
        ->assertStatus(422);
});

test('authenticated users can share a community post', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('community.store'), [
            'body' => 'Rekomendasi komik lokal minggu ini!',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('community_posts', [
        'user_id' => $user->id,
        'body' => 'Rekomendasi komik lokal minggu ini!',
    ]);
});

test('users can like and comment on community posts', function () {
    $post = CommunityPost::factory()->create();
    $reader = User::factory()->create();

    $this->actingAs($reader)
        ->post(route('likes.post', $post->id))
        ->assertRedirect();

    expect($post->fresh()->likes_count)->toBe(1);

    $this->actingAs($reader)
        ->post(route('post-comments.store', $post->id), [
            'body' => 'Setuju sekali!',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('post_comments', [
        'community_post_id' => $post->id,
        'user_id' => $reader->id,
        'body' => 'Setuju sekali!',
    ]);

    expect($post->fresh()->comments_count)->toBe(1);
});

test('users can delete their own community post', function () {
    $author = User::factory()->create();
    $post = CommunityPost::factory()->for($author)->create([
        'image_path' => 'community/test-post.jpg',
    ]);

    $this->actingAs($author)
        ->delete(route('community.destroy', $post))
        ->assertRedirect(route('community.index'));

    $this->assertDatabaseMissing('community_posts', ['id' => $post->id]);
});

test('users cannot delete another users community post unless admin', function () {
    $author = User::factory()->create();
    $other = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $post = CommunityPost::factory()->for($author)->create();

    $this->actingAs($other)
        ->delete(route('community.destroy', $post))
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('community.destroy', $post))
        ->assertRedirect(route('community.index'));

    $this->assertDatabaseMissing('community_posts', ['id' => $post->id]);
});
