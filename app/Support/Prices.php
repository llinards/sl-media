<?php

namespace App\Support;

class Prices
{
    /**
     * Get the starting price of every offer, written the way the current language writes it.
     *
     * @return array<string, string>
     */
    public static function all(): array
    {
        return array_map(self::format(...), config('site.prices'));
    }

    private static function format(int $euros): string
    {
        if (app()->getLocale() === 'en') {
            return '€'.number_format($euros);
        }

        // Latvian separates thousands with a space only from five digits up.
        return number_format($euros, 0, ',', $euros < 10000 ? '' : "\u{00A0}")."\u{00A0}€";
    }
}
