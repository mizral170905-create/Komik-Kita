<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $comic_id
 * @property string $title
 * @property int $number
 * @property bool $is_published
 * @property Carbon|null $published_at
 * @property-read Comic $comic
 */
#[Fillable(['comic_id', 'title', 'number', 'is_published', 'published_at'])]
class Chapter extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Comic, $this>
     */
    public function comic(): BelongsTo
    {
        return $this->belongsTo(Comic::class);
    }

    /**
     * @return HasMany<ComicPage, $this>
     */
    public function pages(): HasMany
    {
        return $this->hasMany(ComicPage::class)->orderBy('page_number');
    }

    /**
     * @return HasMany<Comment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
