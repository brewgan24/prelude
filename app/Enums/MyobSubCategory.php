<?php

namespace App\Enums;

/**
 * Sub categories for the MYOB (Make Your Own Breakfast) category.
 * Case order defines the display order on the customer menu book.
 */
enum MyobSubCategory: string
{
    case Carbs = 'carbs';
    case Eggs = 'eggs';
    case Proteins = 'proteins';
    case Greens = 'greens';
    case AddOns = 'add-ons';

    /** Slug of the category that uses these sub categories. */
    public const CATEGORY_SLUG = 'myob';

    public function label(): string
    {
        return __('menu.sub_categories.'.$this->value);
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}
