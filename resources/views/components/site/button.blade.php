@props([
    'href',
    'inverted' => false,
])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'inline-block rounded-lg px-6.5 py-3.5 text-[1.0625rem]/normal font-bold whitespace-nowrap',
        'bg-ink text-white hover:bg-[#3a4044]' => ! $inverted,
        'bg-white text-ink hover:bg-[#e6e6e6]' => $inverted,
    ]) }}
>
    {{ $slot }}
</a>
