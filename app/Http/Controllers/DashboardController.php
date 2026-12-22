<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Comic;
use App\Models\CommunityPost;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $continueReading = ReadingHistory::query()
            ->where('user_id', $user->id)
            ->with([
                'comic:id,title,slug,cover_path,views_count',
                'comic.creator:id,name,username,avatar_path',
                'chapter:id,title,number',
            ])
            ->latest('updated_at')
            ->take(4)
            ->get();

        $bookmarks = Bookmark::query()
            ->where('user_id', $user->id)
            ->with(['comic:id,title,slug,cover_path,status', 'comic.creator:id,name,username'])
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'bookmarks' => Bookmark::where('user_id', $user->id)->count(),
            'reading' => ReadingHistory::where('user_id', $user->id)->count(),
            'comments' => $user->comments()->count(),
            'following' => $user->following()->count(),
        ];

        $recommended = Comic::published()
            ->with(['creator:id,name,username,avatar_path', 'category:id,name,slug,color'])
            ->withCount(['chapters' => fn ($query) => $query->where('is_published', true)])
            ->popular()
            ->take(4)
            ->get();

        $activity = CommunityPost::query()
            ->with(['user:id,name,username,avatar_path', 'comic:id,title,slug,cover_path'])
            ->withCount(['comments', 'likes'])
            ->latest()
            ->take(3)
            ->get();

        return Inertia::render('Dashboard', [
            'continueReading' => $continueReading,
            'bookmarks' => $bookmarks,
            'recommended' => $recommended,
            'activity' => $activity,
            'stats' => $stats,
        ]);
    }
}
