<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const KEYS = [
        'sambutan',
        'visi',
        'misi',
    ];

    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Load public homepage settings cleanly.
     *
     * @return array{sambutan: string, ketua_nama: string, ketua_jabatan: string, ketua_image: string, visi: string, misi: array<int, string>}
     */
    public static function portalSettings(): array
    {
        $values = static::query()
            ->whereIn('key', self::KEYS)
            ->pluck('value', 'key');

        $misiRaw = (string) ($values['misi'] ?? '');
        $misiItems = collect(preg_split('/\r?\n/', trim($misiRaw)))
            ->map(fn (string $line) => trim(ltrim(trim($line), '-•*')))
            ->filter()
            ->values()
            ->all();

        return [
            'sambutan' => (string) ($values['sambutan'] ?? ''),
            'ketua_nama' => 'Prof. Dr. Ir. Hendrawan Kusuma, M.T.',
            'ketua_jabatan' => 'Ketua Lembaga Penelitian dan Pengabdian kepada Masyarakat',
            'ketua_image' => 'images/demo/ketua_lppm.jpg',
            'visi' => (string) ($values['visi'] ?? ''),
            'misi' => $misiItems,
        ];
    }
}
