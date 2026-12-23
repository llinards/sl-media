@use('App\Support\LocalizedUrl')
@use('App\Support\StructuredData')

<x-layouts.main
    :title="$content['title']"
    :description="$content['description']"
    :structured-data="StructuredData::breadcrumbs([__('site.footer.prices') => LocalizedUrl::to('prices')])"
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
                            @if (config()->has("site.services.{$offer}"))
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
    <x-site.topic-list :heading="$content['questions']['heading']" :items="$content['questions']['items']" class="pb-16 wide:pb-25" />
</x-layouts.main>
