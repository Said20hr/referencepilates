<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteContent extends Model
{
    protected $fillable = ['key', 'type', 'value', 'previous_value', 'updated_by'];

    public const CACHE_KEY = 'site_contents.map';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** key => value for every edited block, cached. Empty if the table is not there yet. */
    public static function map(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn () => Schema::hasTable('site_contents')
                ? static::query()->pluck('value', 'key')->all()
                : []);
        } catch (\Throwable) {
            return [];
        }
    }

    public static function valueFor(string $key): ?string
    {
        return self::map()[$key] ?? null;
    }

    /** URL of an admin-replaceable image, or the default file. */
    public static function imageUrl(string $key, string $defaultAsset): string
    {
        $stored = self::valueFor($key);

        return $stored ? asset('storage/'.$stored) : asset($defaultAsset);
    }

    /** Background photo of the sign-in, sign-up and password pages. */
    public static function authBackground(): string
    {
        return self::imageUrl('auth.background', 'guest/img/web/auth-1600.webp');
    }
}
