<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Comic;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookmarkController extends Controller
{
    public function toggle(Request $request, Comic $comic)
    {
        $existing = Bookmark::query()
            ->where('user_id', $request->user()->id)
            ->where('comic_id', $comic->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $comic->decrement('bookmarks_count');
            Inertia::flash('toast', ['type' => 'success', 'message' => 'Dihapus dari library.']);
        } else {
            Bookmark::create([
                'user_id' => $request->user()->id,
                'comic_id' => $comic->id,
            ]);
            $comic->increment('bookmarks_count');
            Inertia::flash('toast', ['type' => 'success', 'message' => 'Disimpan ke library.']);
        }

        return back();
    }
}
