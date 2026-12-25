<?php

namespace App\Models;

use App\Support\ProjectImage;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'summary' => 'array',
            'industry' => 'array',
            'deliverables' => 'array',
            'solution' => 'array',
            'challenge' => 'array',
            'outcome' => 'array',
            'technologies' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Limit the query to published projects, in the order they are shown.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->ordered();
    }

    /**
     * Sort the projects the way the site shows them.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    /**
     * Get a translated text in the given language, or in the current one.
     */
    public function text(string $field, ?string $locale = null): ?string
    {
        $text = data_get($this->getAttribute($field), $locale ?? app()->getLocale());

        return blank($text) ? null : $text;
    }

    /**
     * Get the address of the "desktop", "mobile" or "before" image.
     */
    public function imageUrl(string $variant): ?string
    {
        $path = $this->getAttribute("{$variant}_image");

        return $path === null ? null : asset(Storage::disk('public')->url($path));
    }

    /**
     * Get the address of a smaller version of the computer screenshot, which shows its first screen.
     */
    public function previewUrl(int $width): ?string
    {
        return $this->desktop_image === null ? null : asset(Storage::disk('public')->url(ProjectImage::previewPath($this->desktop_image, $width)));
    }

    /**
     * List the smaller versions for a "srcset" attribute, so the browser can pick the one it needs.
     */
    public function previewSources(): string
    {
        return implode(', ', array_map(fn (int $width): string => "{$this->previewUrl($width)} {$width}w", ProjectImage::PREVIEW_WIDTHS));
    }

    /**
     * Get the domain of the live site, as people would write it.
     */
    public function host(): string
    {
        return Str::chopStart((string) parse_url($this->url, PHP_URL_HOST), 'www.');
    }

    /**
     * Get the published project shown after this one, starting over after the last.
     */
    public function next(): ?self
    {
        $others = self::query()->published()->whereKeyNot($this->getKey());

        return $others->clone()->whereRowValues(['position', 'id'], '>', [$this->position, $this->getKey()])->first()
            ?? $others->first();
    }
}
