<?php

namespace App\Services;

class NepaliNumberService
{
    private const NEPALI_DIGITS = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];
    private const LATIN_DIGITS = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    public static function toNepaliDigits(string|int|float $value): string
    {
        return str_replace(self::LATIN_DIGITS, self::NEPALI_DIGITS, (string) $value);
    }

    public static function toLatinDigits(string $value): string
    {
        return str_replace(self::NEPALI_DIGITS, self::LATIN_DIGITS, $value);
    }

    public static function formatNepaliComma(float|int|string $number, int $decimals = 0): string
    {
        $num = (float) $number;
        $negative = $num < 0;
        $num = abs($num);

        $formatted = number_format($num, $decimals, '.', '');
        [$intPart, $decPart] = array_pad(explode('.', $formatted), 2, null);

        if (strlen($intPart) > 3) {
            $lastThree = substr($intPart, -3);
            $rest = substr($intPart, 0, -3);
            $restFormatted = implode(',', array_reverse(array_map('strrev', str_split(strrev($rest), 2))));
            $intPart = $restFormatted . ',' . $lastThree;
        }

        $result = $intPart . ($decPart !== null && (int) $decPart > 0 ? '.' . rtrim($decPart, '0') : '');

        return ($negative ? '-' : '') . $result;
    }

    public static function formatCurrency(float|int $amount, ?bool $useNepaliNumerals = null): string
    {
        $useNepali = $useNepaliNumerals ?? self::shouldUseNepaliNumerals();
        $formatted = self::formatNepaliComma($amount, 0);

        if ($useNepali) {
            return 'रु ' . self::toNepaliDigits($formatted);
        }

        return 'रु ' . $formatted;
    }

    public static function formatNumber(float|int|string $value, ?bool $useNepaliNumerals = null): string
    {
        $useNepali = $useNepaliNumerals ?? self::shouldUseNepaliNumerals();
        $str = is_numeric($value) ? self::formatNepaliComma($value) : (string) $value;

        return $useNepali ? self::toNepaliDigits($str) : $str;
    }

    public static function shouldUseNepaliNumerals(): bool
    {
        try {
            if (session()->has('numeral_mode')) {
                return session('numeral_mode') === 'ne';
            }
        } catch (\Throwable) {
            // Session may not be booted in CLI/artisan contexts.
        }

        return app()->getLocale() === 'ne';
    }
}
