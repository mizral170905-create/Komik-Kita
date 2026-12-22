<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChapterRequest;
use App\Models\Chapter;
use App\Models\Comic;
use App\Services\ImageStorageService;
use Inertia\Inertia;

class ChapterController extends Controller
{
    public function __construct(private readonly ImageStorageService $images) {}

    public function store(StoreChapterRequest $request, Comic $comic)
    {
        $this->authorize('update', $comic);

        $data = $request->validated();

        abort_if(
            $comic->chapters()->where('number', $data['number'])->exists(),
            422,
            'Nomor chapter sudah dipakai.',
        );

        $chapter = $comic->chapters()->create([
            'title' => $data['title'],
            'number' => $data['number'],
            'is_published' => (bool) ($data['is_published'] ?? false),
            'published_at' => ($data['is_published'] ?? false) ? now() : null,
        ]);

        $this->storePages($request, $comic, $chapter);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Chapter berhasil ditambahkan.']);

        return back();
    }

    public function update(StoreChapterRequest $request, Comic $comic, Chapter $chapter)
    {
        $this->authorize('update', $comic);
        abort_unless($chapter->comic_id === $comic->id, 404);

        $data = $request->validated();

        abort_if(
            $comic->chapters()
                ->where('number', $data['number'])
                ->whereKeyNot($chapter->id)
                ->exists(),
            422,
            'Nomor chapter sudah dipakai.',
        );

        $wasPublished = $chapter->is_published;

        $chapter->fill([
            'title' => $data['title'],
            'number' => $data['number'],
            'is_published' => (bool) ($data['is_published'] ?? false),
        ]);

        if (! $wasPublished && $chapter->is_published) {
            $chapter->published_at = now();
        }

        $chapter->save();

        $this->storePages($request, $comic, $chapter);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Chapter diperbarui.']);

        return back();
    }

    public function destroy(Comic $comic, Chapter $chapter)
    {
        $this->authorize('update', $comic);
        abort_unless($chapter->comic_id === $comic->id, 404);

        $chapter->pages->each(fn ($page) => $this->images->delete($page->image_path));
        $chapter->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Chapter dihapus.']);

        return back();
    }

    private function storePages(StoreChapterRequest $request, Comic $comic, Chapter $chapter): void
    {
        if (! $request->hasFile('pages')) {
            return;
        }

        $next = (int) $chapter->pages()->max('page_number') + 1;

        foreach ($request->file('pages') as $file) {
            $chapter->pages()->create([
                'image_path' => $this->images->store($file, "comics/pages/{$comic->id}/{$chapter->id}"),
                'page_number' => $next++,
            ]);
        }
    }
}
