<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Comment;
use App\Models\CommunityPost;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();

        $users = User::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            }))
            ->withCount(['comics', 'communityPosts'])
            ->latest()
            ->paginate(10, ['*'], 'users')
            ->withQueryString();

        $comics = Comic::query()
            ->with('creator:id,name,username,avatar_path')
            ->withCount(['chapters', 'comments', 'likes'])
            ->latest()
            ->paginate(10, ['*'], 'comics')
            ->withQueryString();

        return Inertia::render('admin/Dashboard', [
            'users' => $users,
            'comics' => $comics,
            'search' => $search,
            'stats' => [
                'users' => User::count(),
                'creators' => User::where('role', UserRole::Creator->value)->count(),
                'readers' => User::where('role', UserRole::Reader->value)->count(),
                'comics' => Comic::count(),
                'published' => Comic::where('is_published', true)->count(),
                'posts' => CommunityPost::count(),
                'comments' => Comment::count(),
                'views' => (int) Comic::sum('views_count'),
            ],
            'roles' => collect(UserRole::cases())->map(fn (UserRole $role): array => [
                'value' => $role->value,
                'label' => $role->label(),
            ]),
        ]);
    }
}
