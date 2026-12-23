@props([
    'heading',
    'text',
])

@if ($text)
    <section class="site-container grid gap-6 pt-16 wide:grid-cols-[1fr_1.5fr] wide:gap-x-17.5 wide:pt-25">
        <h2 class="text-heading text-balance">{{ $heading }}</h2>
        <p class="max-w-[34em] text-xl/normal whitespace-pre-line">{{ $text }}</p>
    </section>
@endif
