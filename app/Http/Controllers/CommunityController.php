<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommunityPostRequest;
use App\Models\CommunityPost;
use App\Models\User;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CommunityController extends Controller
{
    public function __construct(private readonly ImageStorageService $images) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        $posts = CommunityPost::query()
            ->with([
                'user:id,name,username,avatar_path,role',
                'comic:id,title,slug,cover_path',
                'comments' => fn ($query) => $query->latest()->take(2)->with('user:id,name,username,avatar_path'),
            ])
            ->withCount(['comments', 'likes'])
            ->when($user, fn ($query) => $query->withExists([
                'likes as is_liked' => fn ($query) => $query->where('user_id', $user->id),
            ]))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('community/Index', [
            'posts' => $posts,
            'trending' => CommunityPost::query()
                ->with('user:id,name,username,avatar_path')
                ->withCount('likes')
                ->orderByDesc('likes_count')
                ->take(3)
                ->get(),
            'activeCreators' => User::query()
                ->whereIn('role', ['creator', 'admin'])
                ->withCount(['comics as published_comics_count' => fn ($query) => $query->published()])
                ->orderByDesc('published_comics_count')
                ->take(4)
                ->get(),
        ]);
    }

    public function show(Request $request, CommunityPost $communityPost): Response
    {
        $user = $request->user();

        $communityPost->load([
            'user:id,name,username,avatar_path,role,bio',
            'comic:id,title,slug,cover_path',
            'comments' => fn ($query) => $query->whereNull('parent_id')->latest()->with([
                'user:id,name,username,avatar_path',
                'replies.user:id,name,username,avatar_path',
            ]),
        ])->loadCount(['comments', 'likes'])
            ->loadExists(['likes as is_liked' => fn ($query) => $query->where('user_id', $user?->id)]);

        return Inertia::render('community/Show', [
            'post' => $communityPost,
            'related' => CommunityPost::query()
                ->whereKeyNot($communityPost->id)
                ->with('user:id,name,username,avatar_path')
                ->withCount(['comments', 'likes'])
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    public function store(StoreCommunityPostRequest $request)
    {
        $data = $request->validated();
        $imagePath = $request->hasFile('image')
            ? $this->images->store($request->file('image'), 'community')
            : null;

        CommunityPost::create([
            'user_id' => $request->user()->id,
            'comic_id' => $data['comic_id'] ?? null,
            'body' => $data['body'],
            'image_path' => $imagePath,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Postingan berhasil dibagikan.']);

        return back();
    }

    public function destroy(Request $request, CommunityPost $communityPost)
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $communityPost->user_id === $user->id, 403);

        $this->images->delete($communityPost->image_path);
        $communityPost->likes()->delete();
        $communityPost->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Postingan dihapus.']);

        return to_route('community.index');
    }
}
