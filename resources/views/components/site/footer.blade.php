@use('App\Support\LocalizedUrl')

<footer class="bg-ink text-base text-[#b9c0c4]">
    <div class="site-container pb-11">
        <div class="flex flex-wrap justify-between gap-x-7.5 gap-y-2.5 pb-6">
            <nav aria-label="{{ __('site.nav.services') }}" class="flex flex-wrap gap-x-7.5 gap-y-2.5">
                @foreach (array_keys(config('site.services')) as $service)
                    <a href="{{ LocalizedUrl::to("services.{$service}") }}" class="underline-offset-4 hover:underline">{{ __("services.{$service}.name") }}</a>
                @endforeach
            </nav>
            <div class="flex flex-wrap gap-x-7.5 gap-y-2.5">
                <a href="{{ LocalizedUrl::to('prices') }}" class="underline-offset-4 hover:underline">{{ __('site.footer.prices') }}</a>
                <a href="{{ LocalizedUrl::to('privacy') }}" class="underline-offset-4 hover:underline">{{ __('site.footer.privacy') }}</a>
            </div>
        </div>
        <div class="flex flex-wrap justify-between gap-x-7.5 gap-y-2.5 border-t border-[#33393d] pt-6">
            <span>&copy; {{ now()->year }} {{ config('site.name') }}</span>
            <span>{{ __('site.footer.registration_number') }} {{ config('site.registration_number') }}</span>
            <span>{{ config('site.address') }}</span>
            <a href="mailto:{{ config('site.email') }}" class="underline-offset-4 hover:underline">{{ config('site.email') }}</a>
            <a href="tel:{{ str_replace(' ', '', config('site.phone')) }}" class="underline-offset-4 hover:underline">{{ config('site.phone') }}</a>
        </div>
    </div>
</footer>
