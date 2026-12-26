<?php

namespace App\Models;

use App\Support\DummyPortalData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Grant extends Model
{
    use HasFactory;

    public const CATEGORY_RESEARCH = 'penelitian';

    public const CATEGORY_COMMUNITY = 'pengabdian';

    public const CATEGORIES = [
        self::CATEGORY_RESEARCH,
        self::CATEGORY_COMMUNITY,
    ];

    public const STATUS_UPCOMING = 'Belum Dibuka';

    public const STATUS_OPEN = 'Dibuka';

    public const STATUS_CLOSED = 'Ditutup';

    public const STATUSES = [
        self::STATUS_UPCOMING,
        self::STATUS_OPEN,
        self::STATUS_CLOSED,
    ];

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category',
        'provider',
        'description',
        'requirements',
        'max_funding',
        'open_date',
        'close_date',
        'document_url',
    ];

    protected function casts(): array
    {
        return [
            'max_funding' => 'integer',
            'open_date' => 'date',
            'close_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFilterStatus(Builder $query, string $status): Builder
    {
        $today = Carbon::today(DummyPortalData::TIMEZONE)->toDateString();

        return match ($status) {
            self::STATUS_UPCOMING => $query->whereDate('open_date', '>', $today),
            self::STATUS_OPEN => $query
                ->whereDate('open_date', '<=', $today)
                ->whereDate('close_date', '>=', $today),
            self::STATUS_CLOSED => $query->whereDate('close_date', '<', $today),
            default => $query,
        };
    }

    public function scopeSearchTitle(Builder $query, string $term): Builder
    {
        $needle = '%'.mb_strtolower(trim($term)).'%';

        return $query->whereRaw('LOWER(title) LIKE ?', [$needle]);
    }

    public function status(): string
    {
        return DummyPortalData::grantStatus(
            $this->open_date->toDateString(),
            $this->close_date->toDateString()
        );
    }

    public function maxFundingFormatted(): ?string
    {
        return DummyPortalData::formatRupiah($this->max_funding);
    }

    public function openDateFormatted(bool $fullMonth = false): string
    {
        return DummyPortalData::formatDate($this->open_date->toDateString(), $fullMonth);
    }

    public function closeDateFormatted(bool $fullMonth = false): string
    {
        return DummyPortalData::formatDate($this->close_date->toDateString(), $fullMonth);
    }

    public function safeDocumentUrl(): ?string
    {
        if (empty($this->document_url)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($this->document_url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) ? $this->document_url : null;
    }

    /**
     * Format as view array compatible with existing public components.
     *
     * @return array<string, mixed>
     */
    public function toCardArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'provider' => $this->provider,
            'description' => $this->description,
            'requirements' => $this->requirements,
            'max_funding' => $this->max_funding,
            'max_funding_formatted' => $this->maxFundingFormatted(),
            'open_date' => $this->open_date->toDateString(),
            'close_date' => $this->close_date->toDateString(),
            'open_date_formatted' => $this->openDateFormatted(),
            'open_date_full' => $this->openDateFormatted(true),
            'close_date_formatted' => $this->closeDateFormatted(),
            'close_date_full' => $this->closeDateFormatted(true),
            'status' => $this->status(),
            'document_url' => $this->safeDocumentUrl(),
        ];
    }
}
