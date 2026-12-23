<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Image;
use RuntimeException;

class ProjectImage
{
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
     */
    public static function store(UploadedFile $file, string $variant): string
    {
        [$maxWidth, $maxHeight] = self::SIZES[$variant];

        $image = Image::fromUpload($file);
        [$width, $height] = $image->dimensions();
        $visibleHeight = (int) round($maxHeight * max(1, $width / $maxWidth));

        $path = $image
            ->crop($width, min($height, $visibleHeight))
            ->scale(width: $maxWidth)
            ->toWebp()
            ->quality(80)
            ->storePublicly('projects', 'public');

        return $path ?: throw new RuntimeException("The {$variant} image could not be stored.");
    }
}
