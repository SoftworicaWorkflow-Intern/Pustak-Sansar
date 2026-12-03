<?php

use App\Services\BikramSambatService;
use App\Services\NepaliNumberService;
use Carbon\CarbonInterface;

if (! function_exists('npr')) {
    function npr(float|int|null $amount, ?bool $nepaliNumerals = null): string
    {
        return NepaliNumberService::formatCurrency((float) ($amount ?? 0), $nepaliNumerals);
    }
}

if (! function_exists('ne_num')) {
    function ne_num(float|int|string|null $value, ?bool $nepaliNumerals = null): string
    {
        return NepaliNumberService::formatNumber($value ?? 0, $nepaliNumerals);
    }
}

if (! function_exists('bs_date')) {
    function bs_date(CarbonInterface|string|null $date, ?string $locale = null): string
    {
        if (! $date) {
            return '';
        }

        return app(BikramSambatService::class)->formatBs($date, $locale);
    }
}

if (! function_exists('site_setting')) {
    function site_setting(string $key, mixed $default = null): mixed
    {
        return \App\Models\Setting::getValue($key, $default);
    }
}
