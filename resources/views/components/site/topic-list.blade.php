@use('App\Support\LocalizedUrl')

@props([
    'heading',
    'items',
])

{{-- An item can lead to another page: 'link' => ['page' => route name, 'text' => link text]. --}}
<section {{ $attributes->class('site-container grid gap-9 pt-16 wide:grid-cols-[1fr_1.5fr] wide:gap-x-17.5 wide:pt-25') }}>
    <h2 class="text-heading text-balance">{{ $heading }}</h2>
    <div class="grid gap-9">
        @foreach ($items as $item)
            <div>
                <h3 class="text-2xl/tight font-extrabold tracking-tight text-balance">{{ $item['title'] }}</h3>
                <p class="mt-2 max-w-[34em] text-xl/normal text-soft">
                    {{ $item['text'] }}
                    @isset($item['link'])
                        <a href="{{ LocalizedUrl::to($item['link']['page']) }}" class="font-bold whitespace-nowrap text-ink underline underline-offset-4">{{ $item['link']['text'] }}</a>
                    @endisset
                </p>
            </div>
        @endforeach
    </div>
</section>
