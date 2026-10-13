<?php

namespace App\Models;

use App\Enums\MyobSubCategory;
use App\Models\Concerns\FlushesMenuCache;
use App\Traits\HasLocalizedContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Category extends Model
{
    use FlushesMenuCache, HasFactory, HasLocalizedContent;

    protected $fillable = [
        'name',
        'name_id',
        'slug',
        'type',
        'sort_order',
        'description',
        'description_id',
        'banner_image',
        'icon',
        'price_addons',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'price_addons' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if ($category->isDirty('price_addons')) {
                $addons = array_values(array_filter(
                    MenuItem::normalizePrices($category->price_addons) ?? [],
                    fn (array $row) => filled($row['label']),
                ));

                $category->price_addons = $addons ?: null;
            }
        });

        // Keep the items' type in sync when the category moves between food and drink.
        static::updated(function (Category $category) {
            if ($category->wasChanged('type')) {
                MenuItem::withTrashed()
                    ->where('category_id', $category->id)
                    ->toBase()
                    ->update(['type' => $category->type]);
            }
        });
    }

    /**
     * Optional add-ons for every item in this category, in the active locale.
     *
     * @return list<array{label: string, price: int, formatted: string}>
     */
    public function displayAddons(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return array_map(fn (array $row) => [
            'label' => ($locale !== 'en' && filled($row["label_{$locale}"] ?? null)) ? $row["label_{$locale}"] : $row['label'],
            'price' => $row['price'],
            'formatted' => '+'.MenuItem::formatPriceValue($row['price']),
        ], MenuItem::normalizePrices($this->price_addons) ?? []);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Whether this is the MYOB (Make Your Own Breakfast) category.
     */
    public function isMyob(): bool
    {
        return $this->slug === MyobSubCategory::CATEGORY_SLUG;
    }

    /**
     * Group the loaded menu items by MYOB sub category, in enum order.
     * Items without a sub category are appended in a final group with a null label.
     *
     * @return Collection<int, array{key: ?string, label: ?string, items: Collection<int, MenuItem>}>
     */
    public function menuItemsBySubCategory(): Collection
    {
        $items = $this->menuItems;

        $groups = collect(MyobSubCategory::cases())
            ->map(fn (MyobSubCategory $sub) => [
                'key' => $sub->value,
                'label' => $sub->label(),
                'items' => $items->filter(fn (MenuItem $item) => $item->sub_category === $sub)->values(),
            ]);

        $groups->push([
            'key' => null,
            'label' => null,
            'items' => $items->filter(fn (MenuItem $item) => $item->sub_category === null)->values(),
        ]);

        return $groups->filter(fn (array $group) => $group['items']->isNotEmpty())->values();
    }

    /**
     * Konversi path icon menjadi URL publik yang aman (/storage/...).
     */
    public function getIconUrlAttribute(): ?string
    {
        if (! $this->icon) {
            return null;
        }

        if (Str::startsWith($this->icon, ['http://', 'https://'])) {
            return $this->icon;
        }

        if (Str::startsWith($this->icon, ['/storage/', 'storage/'])) {
            return '/'.ltrim($this->icon, '/');
        }

        return '/storage/'.ltrim($this->icon, '/');
    }
}
