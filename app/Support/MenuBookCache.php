<?php

namespace App\Support;

use App\Models\Category;
use App\Models\DietaryBadge;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Caches the customer menu book (active categories + active items + badges) per tab.
 *
 * Only raw database attributes are cached (no PHP objects), because the cache
 * store refuses to unserialize classes (config/cache.php `serializable_classes`).
 * Models are rehydrated on read exactly as if they came from the database.
 */
class MenuBookCache
{
    public const TABS = ['food', 'drink'];

    protected const TTL_SECONDS = 3600;

    /**
     * @return Collection<int, Category>
     */
    public static function categories(string $type): Collection
    {
        $payload = Cache::remember(self::key($type), self::TTL_SECONDS, fn () => self::build($type));

        return self::hydrate($payload);
    }

    public static function flush(): void
    {
        foreach (self::TABS as $type) {
            Cache::forget(self::key($type));
        }
    }

    public static function key(string $type): string
    {
        return "menu.book.{$type}";
    }

    /**
     * @return array<int, array{attributes: array<string, mixed>, items: array<int, array{attributes: array<string, mixed>, badges: array<int, array<string, mixed>>}>}>
     */
    protected static function build(string $type): array
    {
        return Category::query()
            ->where('is_active', true)
            ->where('type', $type)
            ->with(['menuItems' => function ($query) {
                $query->where('is_active', true)
                    ->with('dietaryBadges')
                    ->orderByDesc('is_available')
                    ->orderBy('name');
            }])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (Category $category) => [
                'attributes' => $category->getAttributes(),
                'items' => $category->menuItems->map(fn (MenuItem $item) => [
                    'attributes' => $item->getAttributes(),
                    'badges' => $item->dietaryBadges
                        ->map(fn (DietaryBadge $badge) => collect($badge->getAttributes())->except('pivot')->all())
                        ->values()
                        ->all(),
                ])->values()->all(),
            ])
            ->values()
            ->all();
    }

    /**
     * @return Collection<int, Category>
     */
    protected static function hydrate(array $payload): Collection
    {
        return new Collection(array_map(function (array $categoryData) {
            $category = (new Category)->newFromBuilder($categoryData['attributes']);

            $items = array_map(function (array $itemData) {
                $item = (new MenuItem)->newFromBuilder($itemData['attributes']);

                $badges = array_map(fn (array $attributes) => (new DietaryBadge)->newFromBuilder($attributes), $itemData['badges']);

                return $item->setRelation('dietaryBadges', new Collection($badges));
            }, $categoryData['items']);

            return $category->setRelation('menuItems', new Collection($items));
        }, $payload));
    }
}
