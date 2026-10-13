<?php

namespace App\Models;

use App\Enums\MyobSubCategory;
use App\Enums\Nutrient;
use App\Models\Concerns\FlushesMenuCache;
use App\Traits\HasLocalizedContent;
use App\Traits\RecordsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    use FlushesMenuCache, HasFactory, HasLocalizedContent, RecordsActivity, SoftDeletes;

    protected $fillable = [
        'name',
        'name_id',
        'slug',
        'description',
        'description_id',
        'price',
        'prices',
        'category_id',
        'sub_category',
        'is_available',
        'is_active',
        'is_recommended',
        'nutrition',
        'model_glb',
        'model_usdz',
        'type',
        'views',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_active' => 'boolean',
        'nutrition' => 'array',
        'views' => 'integer',
        'price' => 'integer',
        'prices' => 'array',
        'sub_category' => MyobSubCategory::class,
    ];

    protected static function booted(): void
    {
        // The item type always follows its category (the admin form never sends `type`).
        static::saving(function (MenuItem $item) {
            if ($item->category_id === null || ($item->exists && ! $item->isDirty(['category_id', 'type']))) {
                return;
            }

            $type = Category::query()->whereKey($item->category_id)->value('type');

            if ($type !== null) {
                $item->type = $type;
            }
        });

        // Sub categories only apply to the MYOB category.
        static::saving(function (MenuItem $item) {
            if ($item->sub_category === null || ! $item->isDirty(['category_id', 'sub_category'])) {
                return;
            }

            $slug = Category::query()->whereKey($item->category_id)->value('slug');

            if ($slug !== MyobSubCategory::CATEGORY_SLUG) {
                $item->sub_category = null;
            }
        });

        // Keep only known, filled nutrients in display order.
        static::saving(function (MenuItem $item) {
            if ($item->isDirty('nutrition')) {
                $item->nutrition = self::normalizeNutrition($item->nutrition);
            }
        });

        // Keep `prices` clean and `price` equal to the first (main) variant.
        static::saving(function (MenuItem $item) {
            $prices = self::normalizePrices($item->prices);

            if ($prices === null) {
                $prices = [['label' => null, 'label_id' => null, 'price' => (int) $item->price]];
            } elseif ($item->isDirty('price') && ! $item->isDirty('prices')) {
                // Legacy writes that only touch `price` update the main variant.
                $prices[0]['price'] = (int) $item->price;
            }

            $item->prices = $prices;
            $item->price = $prices[0]['price'];
        });

        // Remove replaced/cleared 3D model files once nothing references them.
        static::updated(function (MenuItem $item) {
            foreach (self::MODEL_FILE_COLUMNS as $column) {
                if ($item->wasChanged($column)) {
                    self::deleteModelFileIfUnused($item->getOriginal($column));
                }
            }
        });

        // Soft-deleted items keep their files so they can be restored.
        static::forceDeleted(function (MenuItem $item) {
            foreach (self::MODEL_FILE_COLUMNS as $column) {
                self::deleteModelFileIfUnused($item->getAttribute($column));
            }
        });
    }

    /**
     * Columns that store 3D model file paths on the public disk.
     *
     * @var list<string>
     */
    public const MODEL_FILE_COLUMNS = ['model_glb', 'model_usdz'];

    /**
     * Directory on the public disk where 3D model files are uploaded.
     */
    public const MODEL_FILE_DIRECTORY = 'menu-models';

    /**
     * Delete a model file from the public disk when no menu item
     * (including soft-deleted ones) still references it.
     */
    public static function deleteModelFileIfUnused(?string $path): bool
    {
        if (blank($path) || ! Str::startsWith($path, self::MODEL_FILE_DIRECTORY.'/')) {
            return false;
        }

        if (self::modelFileIsReferenced($path)) {
            return false;
        }

        $disk = Storage::disk('public');

        return $disk->exists($path) && $disk->delete($path);
    }

    public static function modelFileIsReferenced(string $path): bool
    {
        return self::withTrashed()
            ->where(function ($query) use ($path) {
                foreach (self::MODEL_FILE_COLUMNS as $column) {
                    $query->orWhere($column, $path);
                }
            })
            ->exists();
    }

    /**
     * Strip unknown/empty nutrient entries and order them by the Nutrient enum.
     *
     * @return array<string, int|float>|null
     */
    public static function normalizeNutrition(mixed $nutrition): ?array
    {
        if (is_string($nutrition)) {
            $nutrition = json_decode($nutrition, true);
        }

        if (! is_array($nutrition)) {
            return null;
        }

        $clean = [];

        foreach (Nutrient::cases() as $nutrient) {
            $value = $nutrition[$nutrient->value] ?? null;

            if ($value === null || $value === '' || ! is_numeric($value)) {
                continue;
            }

            $clean[$nutrient->value] = $value + 0;
        }

        return $clean ?: null;
    }

    /**
     * Drop rows without a valid price, cast prices to int and blank labels to null.
     *
     * @return list<array{label: ?string, label_id: ?string, price: int}>|null
     */
    public static function normalizePrices(mixed $prices): ?array
    {
        if (is_string($prices)) {
            $prices = json_decode($prices, true);
        }

        if (! is_array($prices)) {
            return null;
        }

        $clean = [];

        foreach ($prices as $row) {
            if (! is_array($row)) {
                continue;
            }

            $price = $row['price'] ?? null;

            if ($price === null || $price === '' || ! is_numeric($price)) {
                continue;
            }

            $clean[] = [
                'label' => filled($row['label'] ?? null) ? trim((string) $row['label']) : null,
                'label_id' => filled($row['label_id'] ?? null) ? trim((string) $row['label_id']) : null,
                'price' => (int) $price,
            ];
        }

        return $clean ?: null;
    }

    /**
     * Format a stored price (in thousands, or full rupiah) as e.g. "45K".
     */
    public static function formatPriceValue(int $price): string
    {
        return ($price >= 1000 ? (int) floor($price / 1000) : $price).'K';
    }

    /**
     * Price variants for display in the active locale (label falls back to English).
     *
     * @return list<array{label: ?string, price: int, formatted: string}>
     */
    public function displayPrices(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $prices = self::normalizePrices($this->prices)
            ?? [['label' => null, 'label_id' => null, 'price' => (int) $this->price]];

        return array_map(fn (array $row) => [
            'label' => ($locale !== 'en' && filled($row["label_{$locale}"] ?? null)) ? $row["label_{$locale}"] : $row['label'],
            'price' => $row['price'],
            'formatted' => self::formatPriceValue($row['price']),
        ], $prices);
    }

    /**
     * Variant labels shared by EVERY item in the given list, e.g. ["Single", "Triple"]
     * when all Eggs items come in single/triple portions. Null as soon as one item
     * has a single price or different labels, so labels are then shown per item.
     *
     * @param  iterable<MenuItem>  $items
     * @return list<string>|null
     */
    public static function sharedPriceLabels(iterable $items): ?array
    {
        $shared = null;

        foreach ($items as $item) {
            $prices = $item->displayPrices();

            if (count($prices) < 2) {
                return null;
            }

            $labels = array_map(fn (array $row) => (string) $row['label'], $prices);

            if (in_array('', $labels, true)) {
                return null;
            }

            if ($shared !== null && $shared !== $labels) {
                return null;
            }

            $shared = $labels;
        }

        return $shared;
    }

    /**
     * Filled nutrients for display, in enum order.
     *
     * @return array<int, array{key: string, label: string, value: int|float, unit: string}>
     */
    public function displayNutrients(): array
    {
        $values = self::normalizeNutrition($this->nutrition) ?? [];

        return collect(Nutrient::cases())
            ->filter(fn (Nutrient $nutrient) => array_key_exists($nutrient->value, $values))
            ->map(fn (Nutrient $nutrient) => [
                'key' => $nutrient->value,
                'label' => $nutrient->label(),
                'value' => $values[$nutrient->value],
                'unit' => $nutrient->unit(),
            ])
            ->values()
            ->all();
    }

    /**
     * Count a customer view, at most once per item per 30 minutes per session.
     * Quiet: a customer view is not an admin "update" (no activity log, no cache flush).
     */
    public function recordView(): bool
    {
        $sessionKey = 'menu_item_viewed_'.$this->id;
        $lastViewed = session($sessionKey);

        if ($lastViewed && now()->subMinutes(30)->lessThan($lastViewed)) {
            return false;
        }

        $this->incrementQuietly('views');
        session()->put($sessionKey, now()->toIso8601String());

        return true;
    }

    // ── RELATIONS ──
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function dietaryBadges()
    {
        return $this->belongsToMany(DietaryBadge::class, 'dietary_badge_menu_item');
    }

    // ── SCOPES ──
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)->where('is_available', true);
    }

    public function scopeForMenu($query, string $type)
    {
        return $query->available()
            ->whereHas('category', function ($q) use ($type) {
                $q->where('type', $type)
                    ->where('is_active', true);
            });
    }

    // ── ACCESSORS ──
    public function getFormattedPriceAttribute(): string
    {
        return implode(' / ', array_column($this->displayPrices(), 'formatted'));
    }

    public function getFormattedPriceIdrAttribute(): string
    {
        $price = (int) $this->price;

        return 'Rp '.number_format($price >= 1000 ? $price : $price * 1000, 0, ',', '.');
    }

    public function getGlbAssetAttribute(): ?string
    {
        return $this->toRelativeStoragePath($this->model_glb);
    }

    public function getUsdzAssetAttribute(): ?string
    {
        return $this->toRelativeStoragePath($this->model_usdz);
    }

    public function getHas3dAssetsAttribute(): bool
    {
        return filled($this->model_glb);
    }

    /**
     * Convert model asset path or URL into a safe relative public path.
     *
     * Examples:
     * - models/file.glb
     *   becomes /storage/models/file.glb
     *
     * - storage/models/file.glb
     *   becomes /storage/models/file.glb
     *
     * - http://prelude.test/storage/models/file.glb
     *   becomes /storage/models/file.glb
     */
    private function toRelativeStoragePath(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        // Kalau data di database sudah berupa URL penuh,
        // ambil path-nya saja supaya tidak kena mixed content.
        if (Str::startsWith($value, ['http://', 'https://'])) {
            $path = parse_url($value, PHP_URL_PATH);

            return $path ? '/'.ltrim($path, '/') : null;
        }

        // Kalau sudah berupa /storage/models/file.glb atau storage/models/file.glb
        if (Str::startsWith($value, ['/storage/', 'storage/'])) {
            return '/'.ltrim($value, '/');
        }

        // Kalau database hanya menyimpan models/file.glb
        return '/storage/'.ltrim($value, '/');
    }
}
