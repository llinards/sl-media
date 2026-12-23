@use('App\Support\LocalizedUrl')
@use('App\Support\StructuredData')

<x-layouts.main
    :title="$content['title']"
    :description="$content['description']"
    :structured-data="StructuredData::breadcrumbs([__('site.nav.prices') => LocalizedUrl::to('prices')])"
>
    <div class="site-container grid items-end gap-6.5 pt-8.5 pb-12 wide:grid-cols-[1.5fr_1fr] wide:gap-14 wide:pb-20">
        <h1 class="text-display text-balance">{{ $content['heading'] }}</h1>
        <div>
            <p class="mb-6 max-w-[26em] text-xl/normal text-soft">{{ $content['lead'] }}</p>
            <x-site.button href="#contact">{{ $content['cta'] }}</x-site.button>
        </div>
    </div>

    <section class="bg-mist py-16 wide:py-25">
        <div class="site-container">
            <h2 class="text-heading text-balance">{{ $content['offers']['heading'] }}</h2>
            <dl class="grid gap-11 pt-10 wide:gap-14 wide:pt-14">
                @foreach ($content['offers']['items'] as $offer => $item)
                    <div class="grid gap-x-17.5 gap-y-3 wide:grid-cols-[1fr_1.5fr] wide:items-baseline">
                        <dt class="order-2 text-subheading text-balance">
                            @if (in_array($offer, config('site.services'), true))
                                <a href="{{ LocalizedUrl::to("services.{$offer}") }}" class="underline decoration-2 underline-offset-6">{{ $item['title'] }}</a>
                            @else
                                {{ $item['title'] }}
                            @endif
                        </dt>
                        <dd class="order-1 text-heading whitespace-nowrap">{{ __('prices.offers.from', ['price' => $prices[$offer]]) }}</dd>
                        <dd class="order-3 max-w-[30em] text-xl/normal text-soft wide:col-start-2">{{ $item['text'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <x-site.feature-grid :heading="$content['factors']['heading']" :items="$content['factors']['items']" />
    <x-site.topic-list :heading="$content['running']['heading']" :items="$content['running']['items']" />

    <section class="site-container pt-16 wide:pt-25">
        <div class="grid gap-5 wide:grid-cols-[1fr_1.5fr] wide:gap-x-17.5">
            <h2 class="text-heading text-balance">{{ $content['maintenance']['heading'] }}</h2>
            <p class="max-w-[30em] text-xl/normal wide:pt-2">{{ $content['maintenance']['text'] }}</p>
        </div>
        {{-- Every plan spans the same five rows, so names, prices and hourly rates line up side by side. --}}
        <div class="grid gap-x-14 gap-y-14 pt-10 wide:grid-cols-3 wide:grid-rows-[repeat(5,auto)] wide:gap-y-0 wide:pt-14">
            @foreach ($content['maintenance']['plans'] as $plan)
                <section class="grid content-start wide:row-span-5 wide:grid-rows-subgrid">
                    <h3 class="border-t-4 border-ink pt-5 text-2xl/tight font-extrabold tracking-tight">{{ $plan['title'] }}</h3>
                    <p class="mt-1.5 text-[2rem]/tight font-extrabold tracking-tight">{{ $plan['price'] }}</p>
                    <p class="mt-2 text-soft">{{ $plan['note'] }}</p>
                    <ul class="mt-6 grid content-start gap-2.5">
                        @foreach ($plan['items'] as $item)
                            <li class="relative pl-7">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="absolute top-1.5 left-0 size-4">
                                    <path d="M2 9 L6 13 L14 3" />
                                </svg>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-6 text-soft">{{ $content['maintenance']['extra'] }}: <b class="font-bold whitespace-nowrap text-ink">{{ $plan['hourly'] }}</b></p>
                </section>
            @endforeach
        </div>
    </section>

    <x-site.topic-list :heading="$content['questions']['heading']" :items="$content['questions']['items']" class="pb-16 wide:pb-25" />
</x-layouts.main>
