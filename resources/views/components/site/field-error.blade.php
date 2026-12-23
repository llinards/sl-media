@props(['field'])

@error($field)
    <p role="alert" {{ $attributes->class('mt-2 flex items-center gap-2 text-base font-bold') }}>
        <span aria-hidden="true" class="grid size-5 shrink-0 place-items-center rounded-full bg-white text-sm text-ink">!</span>
        {{ $message }}
    </p>
@enderror
