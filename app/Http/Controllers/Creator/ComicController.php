<?php

namespace App\Http\Controllers\Creator;

use App\Enums\ComicStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComicRequest;
use App\Http\Requests\UpdateComicRequest;
use App\Models\Category;
use App\Models\Comic;
use App\Models\Genre;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ComicController extends Controller
{
    public function __construct(private readonly ImageStorageService $images) {}

    public function index(Request $request): Response
    {
        $comics = Comic::query()
            ->where('user_id', $request->user()->id)
            ->with('category:id,name,slug,color')
            ->withCount(['chapters', 'comments'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('creator/comics/Index', [
            'comics' => $comics,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('creator/comics/Create', $this->formOptions());
    }

    public function store(StoreComicRequest $request)
    {
        $data = $request->validated();
        $genres = $data['genres'] ?? [];

        $comic = Comic::create([
            'user_id' => $request->user()->id,
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'slug' => Comic::uniqueSlug($data['title']),
            'synopsis' => $data['synopsis'],
            'status' => $data['status'],
            'is_published' => (bool) ($data['is_published'] ?? false),
            'published_at' => ($data['is_published'] ?? false) ? now() : null,
            'cover_path' => $request->hasFile('cover')
                ? $this->images->store($request->file('cover'), 'comics/covers')
                : null,
        ]);

        $comic->genres()->sync($genres);

        $message = 'Komik berhasil dibuat. Sekarang tambahkan chapter pertama.';

        if ($request->hasFile('pages')) {
            $chapterIsPublished = (bool) ($data['first_chapter_is_published'] ?? false);

            $chapter = $comic->chapters()->create([
                'title' => $data['first_chapter_title'] ?: 'Chapter 1',
                'number' => 1,
                'is_published' => $chapterIsPublished,
                'published_at' => $chapterIsPublished ? now() : null,
            ]);

            $pageNumber = 1;

            foreach ($request->file('pages') as $file) {
                $chapter->pages()->create([
                    'image_path' => $this->images->store(
                        $file,
                        "comics/pages/{$comic->id}/{$chapter->id}",
                    ),
                    'page_number' => $pageNumber++,
                ]);
            }

            $message = 'Komik dan chapter pertama berhasil dibuat.';
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('creator.comics.edit', $comic);
    }

    public function edit(Request $request, Comic $comic): Response
    {
        $this->authorize('update', $comic);

        $comic->load([
            'category:id,name,slug',
            'genres:id,name,slug',
            'chapters' => fn ($query) => $query
                ->withCount('pages')
                ->with('pages')
                ->orderBy('number'),
        ]);

        return Inertia::render('creator/comics/Edit', [
            'comic' => $comic,
            ...$this->formOptions(),
        ]);
    }

    public function update(UpdateComicRequest $request, Comic $comic)
    {
        $this->authorize('update', $comic);

        $data = $request->validated();
        $wasPublished = $comic->is_published;

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $this->images->store(
                $request->file('cover'),
                'comics/covers',
                $comic->cover_path,
            );
        }

        $publishing = (bool) ($data['is_published'] ?? false);

        $comic->fill([
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'synopsis' => $data['synopsis'],
            'status' => $data['status'],
            'is_published' => $publishing,
            'cover_path' => $data['cover_path'] ?? $comic->cover_path,
        ]);

        if (! $wasPublished && $publishing) {
            $comic->published_at = now();
        }

        if ($comic->isDirty('title')) {
            $comic->slug = Comic::uniqueSlug($data['title'], $comic->id);
        }

        $comic->save();
        $comic->genres()->sync($data['genres'] ?? []);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Komik berhasil diperbarui.']);

        return to_route('creator.comics.edit', $comic);
    }

    public function destroy(Comic $comic)
    {
        $this->authorize('delete', $comic);

        if ($comic->cover_path) {
            Storage::disk('public')->delete($comic->cover_path);
        }

        $comic->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Komik dihapus.']);

        return to_route('creator.comics.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']),
            'genres' => Genre::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'statuses' => collect(ComicStatus::cases())->map(fn (ComicStatus $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
            ]),
        ];
    }
}
