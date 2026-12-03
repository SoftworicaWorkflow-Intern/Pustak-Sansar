<?php

namespace App\Models\Concerns;

trait HasLocalizedFields
{
    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        $primary = "{$field}_{$locale}";
        $fallback = $locale === 'ne' ? "{$field}_en" : "{$field}_ne";

        $value = $this->{$primary} ?? null;

        if (is_string($value) && trim($value) !== '') {
            return $value;
        }

        $fallbackValue = $this->{$fallback} ?? null;

        return is_string($fallbackValue) && trim($fallbackValue) !== '' ? $fallbackValue : null;
    }
}
