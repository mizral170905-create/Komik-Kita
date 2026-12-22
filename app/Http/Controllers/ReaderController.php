<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Comic;
use App\Models\ReadingHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReaderController extends Controller
{
    public function show(Request $request, Comic $comic, Chapter $chapter): Response
    {
        abort_unless($comic->is_published && $chapter->comic_id === $comic->id && $chapter->is_published, 404);

        $chapters = $comic->chapters()
            ->where('is_published', true)
            ->withCount('pages')
            ->get();

        $currentIndex = $chapters->search(fn (Chapter $item): bool => $item->id === $chapter->id);
        $previous = $currentIndex !== false && $currentIndex > 0 ? $chapters[$currentIndex - 1] : null;
        $next = $currentIndex !== false ? $chapters->get($currentIndex + 1) : null;

        $chapter->load(['pages', 'comic.creator:id,name,username,avatar_path']);

        $user = $request->user();

        if ($user) {
            $history = ReadingHistory::firstOrCreate(
                ['user_id' => $user->id, 'comic_id' => $comic->id],
                ['chapter_id' => $chapter->id, 'last_page' => 1],
            );

            if ($history->chapter_id !== $chapter->id) {
                $history->update(['chapter_id' => $chapter->id, 'last_page' => 1]);
            }
        }

        return Inertia::render('read/Show', [
            'comic' => $comic->only(['id', 'title', 'slug', 'cover_path', 'cover_url', 'views_count', 'likes_count', 'bookmarks_count'])
                + ['creator' => $comic->creator?->only(['id', 'name', 'username', 'avatar_url'])],
            'chapter' => $chapter,
            'chapters' => $chapters,
            'previousChapter' => $previous?->only(['id', 'title', 'number']),
            'nextChapter' => $next?->only(['id', 'title', 'number']),
            'isBookmarked' => $user ? $comic->isBookmarkedBy($user) : false,
            'isLiked' => $user ? $comic->isLikedBy($user) : false,
        ]);
    }

    public function progress(Request $request, Comic $comic, Chapter $chapter): RedirectResponse
    {
        abort_unless($chapter->comic_id === $comic->id, 404);

        $data = $request->validate([
            'last_page' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        ReadingHistory::updateOrCreate(
            ['user_id' => $request->user()->id, 'comic_id' => $comic->id],
            ['chapter_id' => $chapter->id, 'last_page' => $data['last_page']],
        );

        return back();
    }
}
