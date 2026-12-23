@use('App\Support\LocalizedUrl')

@props([
    'project',
    'heading' => 'h2',
    'wide' => false,
    'side' => 'left',
])

<article
    data-project="{{ $project->slug }}"
    @if ($wide) data-wide @endif
    style="--project: {{ $project->color }}"
    @class([
        'relative bg-(--project) text-white',
        'py-15 wide:col-span-2 wide:py-22' => $wide,
        'px-5 pt-13.5 pb-14.5 wide:px-14 wide:pt-18 wide:pb-19' => ! $wide,
        'wide:pl-[max(2.75rem,calc((100vw-85rem)/2+2.75rem))]' => ! $wide && $side === 'left',
        'wide:pr-[max(2.75rem,calc((100vw-85rem)/2+2.75rem))]' => ! $wide && $side === 'right',
    ])
>
    <div
        @class([
            'site-container grid gap-6.5 wide:grid-cols-[1fr_1.75fr] wide:items-center wide:gap-16' => $wide,
            'flex flex-col-reverse gap-9' => ! $wide,
        ])
    >
        <div>
            <{{ $heading }}
                @class([
                    'w-fit',
                    'text-heading' => $wide,
                    'text-subheading' => ! $wide,
                ])
                style="view-transition-name: name-{{ $project->slug }}"
            >{{ $project->name }}</{{ $heading }}>
            <p
                @class([
                    'max-w-[26em]',
                    'mt-3.5 mb-6 text-xl/[1.45]' => $wide,
                    'mt-2.5 mb-5 text-[1.1875rem]/[1.45]' => ! $wide,
                ])
            >{{ $project->text('summary') }}</p>
            <a
                href="{{ LocalizedUrl::to('projects.show', $project) }}"
                class="border-b-2 pb-0.5 font-bold after:absolute after:inset-0 after:z-10"
            >{{ __('site.projects.view') }}<span class="sr-only">: {{ $project->name }}</span></a>
        </div>
        <div
            class="project-frame rounded-[10px] bg-white/10 shadow-[0_22px_54px_rgba(0,0,0,0.26)]"
            style="view-transition-name: shot-{{ $project->slug }}"
        >
            <img
                src="{{ $project->imageUrl('desktop') }}"
                alt="{{ __('site.projects.image_alt', ['name' => $project->name]) }}"
                loading="lazy"
                decoding="async"
                class="w-full"
            />
        </div>
    </div>
</article>
