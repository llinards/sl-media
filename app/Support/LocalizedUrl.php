<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class LocalizedUrl
{
    /**
     * Get the address of a public page in the given language, or in the current one.
     */
    public static function to(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        return route(self::routeName($name, $locale ?? app()->getLocale()), $parameters);
    }

    /**
     * Get the address of the current page in the given language, or that language's homepage when it has none.
     */
    public static function alternate(string $locale): string
    {
        $route = Route::current();
        $name = Str::chopStart((string) $route?->getName(), 'en.');

        if ($name === '' || $route->isFallback || ! Route::has(self::routeName($name, $locale))) {
            return self::to('home', locale: $locale);
        }

        $parameters = Arr::only($route->originalParameters(), $route->parameterNames());

        return self::to($name, $parameters, $locale);
    }

    private static function routeName(string $name, string $locale): string
    {
        return $locale === 'en' ? "en.{$name}" : $name;
    }
}
