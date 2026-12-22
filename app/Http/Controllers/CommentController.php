<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comic;
use App\Models\Comment;
use App\Notifications\NewCommentNotification;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Comic $comic)
    {
        abort_unless($comic->is_published, 404);

        $data = $request->validated();

        if (! empty($data['parent_id'])) {
            $parent = Comment::query()->whereKey($data['parent_id'])->firstOrFail();

            abort_unless($parent->comic_id === $comic->id, 422);
        }

        if (! empty($data['chapter_id'])) {
            abort_unless(
                $comic->chapters()->whereKey($data['chapter_id'])->exists(),
                422,
            );
        }

        $comment = Comment::create([
            'user_id' => $request->user()->id,
            'comic_id' => $comic->id,
            'chapter_id' => $data['chapter_id'] ?? null,
            'parent_id' => $data['parent_id'] ?? null,
            'body' => $data['body'],
        ]);

        $comic->increment('comments_count');

        if ($comic->user_id !== $request->user()->id) {
            $comic->creator->notify(new NewCommentNotification($request->user(), $comment));
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Komentar terkirim.']);

        return back();
    }

    public function destroy(Request $request, Comment $comment)
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $comment->user_id === $user->id, 403);

        $comment->comic()->decrement('comments_count', 1);
        $comment->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Komentar dihapus.']);

        return back();
    }
}
