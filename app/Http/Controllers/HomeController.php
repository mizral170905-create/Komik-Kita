<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Comic;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $comicRelations = [
            'creator:id,name,username,avatar_path,bio',
            'category:id,name,slug,color',
        ];

        $popular = Comic::published()
            ->with($comicRelations)
            ->withCount(['chapters' => fn ($query) => $query->where('is_published', true)])
            ->popular()
            ->take(8)
            ->get();

        $latest = Comic::published()
            ->with($comicRelations)
            ->withCount(['chapters' => fn ($query) => $query->where('is_published', true)])
            ->latest('published_at')
            ->take(8)
            ->get();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['comics as comics_count' => fn ($query) => $query->published()])
            ->orderByDesc('comics_count')
            ->get();

        $creators = User::query()
            ->where('role', UserRole::Creator->value)
            ->withCount([
                'comics as published_comics_count' => fn ($query) => $query->published(),
                'followers',
            ])
            ->orderByDesc('followers_count')
            ->orderByDesc('published_comics_count')
            ->take(4)
            ->get();

        $updates = Chapter::query()
            ->where('is_published', true)
            ->whereHas('comic', fn ($query) => $query->published())
            ->with(['comic:id,title,slug,cover_path', 'comic.creator:id,name,username,avatar_path'])
            ->withCount('pages')
            ->latest('published_at')
            ->take(5)
            ->get();

        return Inertia::render('Welcome', [
            'popularComics' => $popular,
            'latestComics' => $latest,
            'categories' => $categories,
            'creators' => $creators,
            'updates' => $updates,
            'stats' => [
                'comics' => Comic::published()->count(),
                'creators' => User::where('role', UserRole::Creator->value)->count(),
                'readers' => User::where('role', UserRole::Reader->value)->count(),
                'chapters' => Chapter::where('is_published', true)->count(),
            ],
        ]);
    }
}
