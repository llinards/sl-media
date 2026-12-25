<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ProjectImage
{
    /**
     * The widths of the smaller versions of a computer screenshot.
     */
    public const array PREVIEW_WIDTHS = [800, 1200, 1600];

    /**
     * The largest width and height the site shows of each image.
     */
    private const array SIZES = [
        'desktop' => [1600, 4000],
        'mobile' => [780, 1688],
        'before' => [1600, 1000],
    ];

    /**
     * Store an uploaded screenshot as a smaller WebP image, keeping its top part when it is too long.
     *
     * Every image gets a new file name, so visitors never see an old one from their browser's memory.
     * The disk decides that images are public, because buckets on Laravel Cloud refuse files that ask for it.
     */
    public static function store(UploadedFile $file, string $variant): string
    {
        [$maxWidth, $maxHeight] = self::SIZES[$variant];

        // Laravel Cloud keeps uploads in a bucket, and only get() can read them from there.
        $image = Image::fromBytes($file->get());
        [$width, $height] = $image->dimensions();
        $visibleHeight = (int) round($maxHeight * max(1, $width / $maxWidth));

        $path = $image
            ->crop($width, min($height, $visibleHeight))
            ->scale(width: $maxWidth)
            ->toWebp()
            ->quality(80)
            ->store('projects', 'public');

        if ($path === false) {
            throw new RuntimeException("The {$variant} image could not be stored.");
        }

        if ($variant === 'desktop') {
            self::storePreviews($path);
        }

        return $path;
    }

    /**
     * Store smaller versions of the first screen of a computer screenshot.
     *
     * Only a mouse can scroll through the whole screenshot, so phones never need the rest of it.
     */
    public static function storePreviews(string $path): void
    {
        $image = Image::fromStorage($path, 'public');
        [$width, $height] = $image->dimensions();
        $firstScreen = $image->crop($width, min($height, (int) round($width / 1.6)))->toWebp()->quality(80);

        foreach (self::PREVIEW_WIDTHS as $previewWidth) {
            $preview = self::previewPath($path, $previewWidth);

            if ($firstScreen->scale(width: $previewWidth)->storeAs(dirname($preview), basename($preview), 'public') === false) {
                throw new RuntimeException("The image {$preview} could not be stored.");
            }
        }
    }

    public static function previewPath(string $path, int $width): string
    {
        return Str::chopEnd($path, '.webp')."-{$width}.webp";
    }

    /**
     * Delete images together with their smaller versions.
     *
     * @param  list<string>  $paths
     */
    public static function delete(array $paths): void
    {
        foreach ($paths as $path) {
            Storage::disk('public')->delete([
                $path,
                ...array_map(fn (int $width): string => self::previewPath($path, $width), self::PREVIEW_WIDTHS),
            ]);
        }
    }
}
