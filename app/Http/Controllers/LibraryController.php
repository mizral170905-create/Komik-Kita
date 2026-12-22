<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LibraryController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('library/Index', [
            'bookmarks' => Bookmark::query()
                ->where('user_id', $user->id)
                ->with([
                    'comic.creator:id,name,username,avatar_path',
                    'comic.category:id,name,slug,color',
                ])
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'history' => ReadingHistory::query()
                ->where('user_id', $user->id)
                ->with([
                    'comic:id,title,slug,cover_path',
                    'comic.creator:id,name,username',
                    'chapter:id,title,number',
                ])
                ->latest('updated_at')
                ->take(10)
                ->get(),
        ]);
    }
}
