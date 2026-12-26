<?php

namespace App\Models;

use App\Support\DummyPortalData;
use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    public const TYPE_NEWS = 'berita';

    public const TYPE_ANNOUNCEMENT = 'pengumuman';

    public const TYPES = [
        self::TYPE_NEWS,
        self::TYPE_ANNOUNCEMENT,
    ];

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'slug',
        'content',
        'image',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->whereNotNull('published_at')
            ->where('published_at', '<=', Carbon::now(DummyPortalData::TIMEZONE));
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $needle = '%'.mb_strtolower(trim($term)).'%';

        return $query->where(function (Builder $query) use ($needle) {
            $query->whereRaw('LOWER(title) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(content) LIKE ?', [$needle]);
        });
    }

    public function excerpt(int $limit = 160): string
    {
        $normalized = preg_replace('/\s+/', ' ', trim((string) $this->content)) ?? '';

        return Str::limit($normalized, $limit);
    }

    public function statusLabel(): string
    {
        if ($this->published_at === null) {
            return 'Draf';
        }

        $now = Carbon::now(DummyPortalData::TIMEZONE);

        return $this->published_at->timezone(DummyPortalData::TIMEZONE)->lte($now)
            ? 'Terbit'
            : 'Terjadwal';
    }

    public function publishedDateFormatted(): ?string
    {
        if ($this->published_at === null) {
            return null;
        }

        return DummyPortalData::formatDate(
            $this->published_at->timezone(DummyPortalData::TIMEZONE)->toDateTimeString()
        );
    }

    public function publishedDateTimeFormatted(): ?string
    {
        if ($this->published_at === null) {
            return null;
        }

        return DummyPortalData::formatDateTime(
            $this->published_at->timezone(DummyPortalData::TIMEZONE)->toDateTimeString()
        );
    }

    public function imageUrl(): ?string
    {
        return MediaStorage::url($this->image);
    }

    public function authorName(): string
    {
        return $this->user?->name ?? 'LPPM';
    }

    public function deleteStoredImage(): void
    {
        MediaStorage::delete($this->image);
    }
}
