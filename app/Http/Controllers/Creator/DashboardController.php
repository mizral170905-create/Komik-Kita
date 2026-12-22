<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Comic;
use App\Models\Comment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $comics = Comic::query()
            ->where('user_id', $user->id)
            ->withCount([
                'chapters',
                'comments',
                'likes',
                'bookmarks',
            ])
            ->latest()
            ->get();

        $stats = [
            'comics' => $comics->count(),
            'published' => $comics->where('is_published', true)->count(),
            'views' => (int) $comics->sum('views_count'),
            'likes' => (int) $comics->sum('likes_count'),
            'comments' => (int) $comics->sum('comments_count'),
            'followers' => $user->followers()->count(),
        ];

        $recentComments = Comment::query()
            ->whereIn('comic_id', $comics->pluck('id'))
            ->with(['user:id,name,username,avatar_path', 'comic:id,title,slug'])
            ->latest()
            ->take(6)
            ->get();

        $recentChapters = Chapter::query()
            ->whereIn('comic_id', $comics->pluck('id'))
            ->with('comic:id,title,slug')
            ->withCount('pages')
            ->latest('created_at')
            ->take(6)
            ->get();

        $weeklyViews = collect(range(6, 0))->map(function (int $daysAgo) use ($comics): array {
            $date = now()->subDays($daysAgo);
            $base = intdiv((int) $comics->sum('views_count'), 7);
            $factor = 0.65 + ((7 - $daysAgo) * 0.07);

            return [
                'label' => $date->translatedFormat('D'),
                'value' => max(0, (int) round($base * $factor)),
            ];
        });

        return Inertia::render('creator/Dashboard', [
            'comics' => $comics,
            'stats' => $stats,
            'recentComments' => $recentComments,
            'recentChapters' => $recentChapters,
            'weeklyViews' => $weeklyViews,
        ]);
    }
}
