<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Localized accessors for models storing English content in `name`/`description`
 * and Indonesian content in `name_id`/`description_id`.
 */
trait HasLocalizedContent
{
    protected function localizedName(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->translated('name'));
    }

    protected function localizedDescription(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->translated('description'));
    }

    /**
     * Return the attribute in the active locale, falling back to English.
     */
    public function translated(string $attribute, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        if ($locale !== 'en') {
            $value = $this->getAttribute("{$attribute}_{$locale}");

            if (filled($value)) {
                return $value;
            }
        }

        return $this->getAttribute($attribute);
    }
}
