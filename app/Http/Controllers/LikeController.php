<?php

namespace App\Http\Controllers;

use App\Models\Comic;
use App\Models\CommunityPost;
use App\Models\Like;
use App\Notifications\NewLikeNotification;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LikeController extends Controller
{
    public function comic(Request $request, Comic $comic)
    {
        $this->toggle($request, $comic, 'likes_count', 'comic', $comic->creator);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Suka diperbarui.']);

        return back();
    }

    public function post(Request $request, CommunityPost $communityPost)
    {
        $this->toggle($request, $communityPost, 'likes_count', 'community_post', $communityPost->user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Suka diperbarui.']);

        return back();
    }

    private function toggle(Request $request, Comic|CommunityPost $likeable, string $counter, string $type, mixed $owner): void
    {
        $user = $request->user();

        $existing = Like::query()
            ->where('user_id', $user->id)
            ->where('likeable_type', $type)
            ->where('likeable_id', $likeable->getKey())
            ->first();

        if ($existing) {
            $existing->delete();
            $likeable->decrement($counter);

            return;
        }

        Like::create([
            'user_id' => $user->id,
            'likeable_type' => $type,
            'likeable_id' => $likeable->getKey(),
        ]);

        $likeable->increment($counter);

        if ($owner && $owner->id !== $user->id) {
            $owner->notify(new NewLikeNotification(
                $user,
                $likeable instanceof Comic
                    ? "{$user->name} menyukai komik \"{$likeable->title}\"."
                    : "{$user->name} menyukai postingan kamu.",
                $likeable instanceof Comic
                    ? route('comics.show', $likeable->slug)
                    : route('community.show', $likeable->getKey()),
            ));
        }
    }
}
