<section id="contact" class="bg-ink pt-15 pb-15 text-white wide:pt-26 wide:pb-21">
    <div class="site-container grid gap-10 wide:grid-cols-[1.2fr_1fr] wide:gap-15">
        <div>
            <h2 class="text-heading text-balance">{{ __('site.contact.heading') }}</h2>
            <p class="mt-4.5 max-w-[28em] text-xl/normal text-[#b9c0c4]">{{ __('site.contact.text') }}</p>
            <p class="mt-6 text-[#b9c0c4]">
                {{ __('site.contact.call') }}
                <a href="tel:{{ str_replace(' ', '', config('site.phone')) }}" class="font-bold whitespace-nowrap text-white underline-offset-4 hover:underline">
                    {{ config('site.phone') }}
                </a>
            </p>
        </div>
        <livewire:review-request-form />
    </div>
</section>
