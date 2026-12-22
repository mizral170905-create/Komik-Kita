<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostCommentRequest;
use App\Models\CommunityPost;
use App\Models\PostComment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostCommentController extends Controller
{
    public function store(StorePostCommentRequest $request, CommunityPost $communityPost)
    {
        $data = $request->validated();

        $comment = PostComment::create([
            'community_post_id' => $communityPost->id,
            'user_id' => $request->user()->id,
            'parent_id' => $data['parent_id'] ?? null,
            'body' => $data['body'],
        ]);

        $communityPost->increment('comments_count');

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Komentar terkirim.']);

        return back();
    }

    public function destroy(Request $request, PostComment $postComment)
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $postComment->user_id === $user->id, 403);

        $postComment->post()->decrement('comments_count', 1);
        $postComment->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Komentar dihapus.']);

        return back();
    }
}
