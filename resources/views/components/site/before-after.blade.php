@props([
    'project',
    'intro' => false,
])

@php
    $split = $intro ? 38 : 46;
    $screen = 'absolute top-0 left-1/2 aspect-[1440/900] h-full min-w-full -translate-x-1/2 overflow-hidden';
@endphp

{{-- Without JavaScript only the new site shows: everything marked data-needs-js stays hidden. --}}
<div
    data-before-after
    @if ($intro) data-intro @endif
    {{ $attributes->class('relative aspect-4/5 overflow-hidden rounded-[14px] bg-mist ring-1 ring-line wide:aspect-[1440/800]')->style("--split: {$split}%") }}
>
    <div class="{{ $screen }}">
        {{-- On phones the frame is tall, so the image is about twice as wide as the screen. --}}
        <x-site.screenshot
            :$project
            :alt="__('site.projects.new_alt', ['name' => $project->name])"
            sizes="(min-width: 85rem) 79.5rem, (min-width: 53.75rem) 100vw, 200vw"
            :fetchpriority="$intro ? 'high' : null"
            :loading="$intro ? null : 'lazy'"
        />
    </div>
    <div data-needs-js class="absolute inset-0 [clip-path:inset(0_calc(100%-var(--split))_0_0)]">
        <div class="{{ $screen }}">
            <img
                src="{{ $project->imageUrl('before') }}"
                alt="{{ __('site.projects.old_alt', ['name' => $project->name]) }}"
                class="w-full"
                @unless ($intro) loading="lazy" @endunless
            />
        </div>
    </div>
    <input
        data-needs-js
        type="range"
        min="0"
        max="100"
        value="{{ $split }}"
        autocomplete="off"
        aria-label="{{ __('site.projects.compare') }}"
        class="peer absolute inset-0 z-10 size-full cursor-ew-resize touch-pan-y opacity-0"
    />
    <span data-needs-js class="pointer-events-none absolute inset-y-0 left-(--split) w-0.75 -translate-x-1/2 bg-white"></span>
    <span
        data-needs-js
        class="pointer-events-none absolute top-1/2 left-(--split) grid size-17 -translate-1/2 place-items-center rounded-full bg-white shadow-[0_6px_24px_rgba(17,19,20,0.3)] outline-offset-3 outline-ink peer-focus-visible:outline-4"
    >
        <span class="aspect-[120/150] w-6.5 bg-ink mask-contain mask-no-repeat" style="mask-image: url('{{ asset('logo-x.png') }}')"></span>
    </span>
    <span data-needs-js class="pointer-events-none absolute bottom-5 left-5 rounded-[7px] bg-ink px-3.75 py-1.5 text-base font-bold text-white">
        {{ __('site.projects.before') }}
    </span>
    <span data-needs-js class="pointer-events-none absolute right-5 bottom-5 rounded-[7px] bg-ink px-3.75 py-1.5 text-base font-bold text-white">
        {{ __('site.projects.after') }}
    </span>
</div>
