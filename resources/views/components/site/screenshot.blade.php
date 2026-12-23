@props([
    'project',
    'sizes',
    'alt' => __('site.projects.image_alt', ['name' => $project->name]),
    'scrolls' => false,
])

{{-- Hovering scrolls through the whole screenshot, so only visitors with a mouse download all of it. --}}
@if ($scrolls)
    <picture class="contents">
        <source media="(hover: none), (prefers-reduced-motion: reduce)" srcset="{{ $project->previewSources() }}" sizes="{{ $sizes }}" />
        <img src="{{ $project->imageUrl('desktop') }}" alt="{{ $alt }}" {{ $attributes->class('w-full') }} />
    </picture>
@else
    <img
        src="{{ $project->previewUrl(1600) }}"
        srcset="{{ $project->previewSources() }}"
        sizes="{{ $sizes }}"
        alt="{{ $alt }}"
        {{ $attributes->class('w-full') }}
    />
@endif
