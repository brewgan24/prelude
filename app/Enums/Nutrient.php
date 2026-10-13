<?php

namespace App\Enums;

/**
 * Nutrients that can be shown on a menu item.
 * Case order defines the display order; values are the keys inside menu_items.nutrition.
 */
enum Nutrient: string
{
    case Calories = 'calories';
    case Protein = 'protein';
    case Carbs = 'carbs';
    case Fat = 'fat';
    case Fiber = 'fiber';
    case Sugar = 'sugar';

    public function label(): string
    {
        return __('menu.'.$this->value);
    }

    public function unit(): string
    {
        return match ($this) {
            self::Calories => 'kcal',
            default => 'g',
        };
    }
}
