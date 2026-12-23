@use('App\Support\LocalizedUrl')

{{--
    The arrows grow out of the black box and are drawn like the logo. On phones both services take up equal rows, so
    stretching the drawing to the height of the list keeps every arrow pointing at the middle of its service.
--}}
<section id="services" class="site-container py-19 wide:py-30">
    <div class="mx-auto max-w-[64rem]">
        <div class="mx-auto rounded-[1.75rem] bg-ink px-7 py-9 text-white wide:w-[72%] wide:p-12 wide:text-center">
            <h2 class="text-heading text-balance">{{ __('site.services.heading') }}</h2>
            <p class="mt-5.5 text-[#b9c0c4] wide:mx-auto wide:max-w-[28em] wide:text-balance">{{ __('site.services.text') }}</p>
        </div>

        <div data-arrows aria-hidden="true" class="-mt-2 hidden text-ink wide:block">
            <svg
                viewBox="0 0 1024 200"
                fill="none"
                stroke="currentColor"
                stroke-width="15"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="w-full overflow-visible"
            >
                <path data-shaft pathLength="1" d="M448 0 C452 112 262 34 256 176" />
                <path data-head pathLength="1" d="M220 142 C235 152 247 165 256 181 C263 164 274 151 291 139" />
                <path data-shaft pathLength="1" d="M578 0 C570 120 756 28 768 176" />
                <path data-head pathLength="1" d="M731 138 C747 150 759 164 768 181 C775 165 787 153 803 143" />
            </svg>
        </div>

        <div class="grid grid-cols-[5.5rem_1fr] wide:block">
            <div data-arrows aria-hidden="true" class="relative -mt-2 text-ink wide:hidden">
                <svg
                    viewBox="0 0 88 420"
                    preserveAspectRatio="none"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="11"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="absolute inset-0 size-full overflow-visible"
                >
                    <path data-shaft pathLength="1" d="M42 0 C34 44 20 107 74 105" />
                    <path data-head pathLength="1" d="M58 82 C63 91 69 99 76 105 C69 111 63 119 59 129" />
                    <path data-shaft pathLength="1" d="M14 0 C4 110 -2 230 8 272 C15 304 42 317 74 315" />
                    <path data-head pathLength="1" d="M57 291 C63 301 69 309 76 315 C69 321 62 330 58 340" />
                </svg>
            </div>
            <dl class="grid auto-rows-fr wide:grid-cols-2 wide:pt-4 wide:text-center">
                @foreach (__('site.services.items') as $service)
                    <div class="flex flex-col justify-center gap-2 py-8 wide:justify-start wide:px-4 wide:py-0">
                        <dt class="text-subheading text-balance">
                            @isset($service['page'])
                                <a href="{{ LocalizedUrl::to("services.{$service['page']}") }}" class="decoration-3 underline-offset-6 hover:underline">{{ $service['title'] }}</a>
                            @else
                                {{ $service['title'] }}
                            @endisset
                        </dt>
                        <dd class="text-soft wide:mx-auto wide:max-w-[22em] wide:text-balance">{{ $service['text'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
