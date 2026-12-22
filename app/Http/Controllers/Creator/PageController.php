<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Comic;
use App\Models\ComicPage;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PageController extends Controller
{
    public function __construct(private readonly ImageStorageService $images) {}

    public function store(Request $request, Comic $comic, Chapter $chapter)
    {
        $this->authorize('update', $comic);
        abort_unless($chapter->comic_id === $comic->id, 404);

        $request->validate([
            'pages' => ['required', 'array', 'max:40'],
            'pages.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $next = (int) $chapter->pages()->max('page_number') + 1;

        foreach ($request->file('pages') as $file) {
            $chapter->pages()->create([
                'image_path' => $this->images->store($file, "comics/pages/{$comic->id}/{$chapter->id}"),
                'page_number' => $next++,
            ]);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Halaman berhasil diunggah.']);

        return back();
    }

    public function destroy(Comic $comic, Chapter $chapter, ComicPage $page)
    {
        $this->authorize('update', $comic);
        abort_unless($chapter->comic_id === $comic->id && $page->chapter_id === $chapter->id, 404);

        $this->images->delete($page->image_path);
        $page->delete();

        $chapter->pages()->get()->each(function (ComicPage $item, int $index): void {
            $item->update(['page_number' => $index + 1]);
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Halaman dihapus.']);

        return back();
    }
}
