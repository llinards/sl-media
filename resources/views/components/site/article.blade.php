@props(['title'])

<article
    {{ $attributes->class('site-container py-8.5 pb-20 wide:pb-30 [&_a]:font-bold [&_a]:underline [&_a]:underline-offset-4 [&_h2]:mt-12 [&_h2]:text-subheading [&_p]:mt-4 [&_p]:max-w-[38em]') }}
>
    <h1 class="text-display text-balance">{{ $title }}</h1>
    {{ $slot }}
</article>
