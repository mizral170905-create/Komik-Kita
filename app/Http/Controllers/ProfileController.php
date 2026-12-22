<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function show(Request $request, User $user): Response
    {
        abort_unless($user->is_active, 404);

        $viewer = $request->user();

        $user->loadCount([
            'comics as published_comics_count' => fn ($query) => $query->published(),
            'followers',
            'following',
        ]);

        $comics = $user->comics()
            ->published()
            ->with(['creator:id,name,username,avatar_path', 'category:id,name,slug,color'])
            ->withCount(['chapters' => fn ($query) => $query->where('is_published', true)])
            ->latest('published_at')
            ->take(8)
            ->get();

        $posts = $user->communityPosts()
            ->with('comic:id,title,slug,cover_path')
            ->withCount(['comments', 'likes'])
            ->latest()
            ->take(4)
            ->get();

        return Inertia::render('profile/Show', [
            'profileUser' => $user,
            'comics' => $comics,
            'posts' => $posts,
            'isFollowing' => $viewer && $viewer->id !== $user->id
                ? $viewer->isFollowing($user)
                : false,
            'isOwnProfile' => $viewer?->id === $user->id,
        ]);
    }
}
