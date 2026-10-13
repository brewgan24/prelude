<?php

namespace App\Models\Concerns;

use App\Support\MenuBookCache;

/**
 * Clears the cached customer menu book whenever the model changes.
 *
 * Uses `saved` (not `updated`) so quiet writes such as the views counter
 * (incrementQuietly) do not invalidate the cache.
 */
trait FlushesMenuCache
{
    protected static function bootFlushesMenuCache(): void
    {
        static::saved(fn () => MenuBookCache::flush());
        static::deleted(fn () => MenuBookCache::flush());

        if (method_exists(static::class, 'restored')) {
            static::restored(fn () => MenuBookCache::flush());
        }
    }
}
