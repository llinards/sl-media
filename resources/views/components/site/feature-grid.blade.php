@props([
    'heading',
    'items',
])

<section class="site-container pt-16 wide:pt-25">
    <h2 class="text-heading text-balance">{{ $heading }}</h2>
    <dl class="grid gap-x-14 gap-y-9 pt-9 wide:grid-cols-3 wide:gap-y-12 wide:pt-13">
        @foreach ($items as $item)
            <div>
                <dt class="text-2xl/tight font-extrabold tracking-tight">{{ $item['title'] }}</dt>
                <dd class="mt-2.5 max-w-[24em] text-soft">{{ $item['text'] }}</dd>
            </div>
        @endforeach
    </dl>
</section>
