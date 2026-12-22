<?php

namespace App\Http\Controllers;

use App\Enums\ComicStatus;
use App\Models\Category;
use App\Models\Comic;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ComicController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'genre' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'in:'.implode(',', ComicStatus::values())],
            'sort' => ['nullable', 'string', 'in:popular,latest,title,likes'],
        ]);

        $user = $request->user();

        $comics = Comic::query()
            ->published()
            ->search($filters['search'] ?? null)
            ->when($filters['category'] ?? null, fn (Builder $query, string $slug) => $query->whereHas(
                'category',
                fn (Builder $query) => $query->where('slug', $slug),
            ))
            ->when($filters['genre'] ?? null, fn (Builder $query, string $slug) => $query->whereHas(
                'genres',
                fn (Builder $query) => $query->where('slug', $slug),
            ))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($user, fn (Builder $query) => $query->withExists([
                'bookmarks as is_bookmarked' => fn (Builder $query) => $query->where('user_id', $user->id),
            ]))
            ->with([
                'creator:id,name,username,avatar_path',
                'category:id,name,slug,color',
                'genres:id,name,slug',
            ])
            ->withCount(['chapters' => fn (Builder $query) => $query->where('is_published', true)]);

        match ($filters['sort'] ?? 'popular') {
            'latest' => $comics->latest('published_at'),
            'title' => $comics->orderBy('title'),
            'likes' => $comics->orderByDesc('likes_count'),
            default => $comics->popular(),
        };

        return Inertia::render('comics/Index', [
            'comics' => $comics->paginate(12)->withQueryString(),
            'categories' => Category::query()
                ->where('is_active', true)
                ->withCount(['comics as comics_count' => fn (Builder $query) => $query->published()])
                ->orderBy('name')
                ->get(),
            'genres' => Genre::query()
                ->withCount(['comics as comics_count' => fn (Builder $query) => $query->published()])
                ->orderBy('name')
                ->get(),
            'filters' => $filters,
            'statuses' => collect(ComicStatus::cases())->map(fn (ComicStatus $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
            ]),
        ]);
    }

    public function show(Request $request, Comic $comic): Response
    {
        abort_unless($comic->is_published, 404);

        $user = $request->user();
        $sessionKey = "viewed_comic_{$comic->id}";

        if (! $request->session()->has($sessionKey)) {
            $comic->increment('views_count');
            $request->session()->put($sessionKey, true);
            $comic->refresh();
        }

        $comic->load([
            'creator:id,name,username,avatar_path,bio',
            'category:id,name,slug,color',
            'genres:id,name,slug',
            'chapters' => fn ($query) => $query->where('is_published', true)->withCount('pages'),
        ]);

        if ($user) {
            $comic->load(['readingHistories' => fn ($query) => $query->where('user_id', $user->id)]);
        }

        $comments = $comic->comments()
            ->whereNull('parent_id')
            ->with([
                'user:id,name,username,avatar_path',
                'replies.user:id,name,username,avatar_path',
            ])
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return Inertia::render('comics/Show', [
            'comic' => $comic,
            'comments' => $comments,
            'isLiked' => $comic->isLikedBy($user),
            'isBookmarked' => $comic->isBookmarkedBy($user),
            'readingHistory' => $user
                ? $comic->readingHistories->first()
                : null,
            'related' => Comic::published()
                ->whereKeyNot($comic->id)
                ->when($comic->category_id, fn (Builder $query) => $query->where('category_id', $comic->category_id))
                ->with(['creator:id,name,username,avatar_path', 'category:id,name,slug,color'])
                ->withCount(['chapters' => fn (Builder $query) => $query->where('is_published', true)])
                ->popular()
                ->take(4)
                ->get(),
        ]);
    }
}
