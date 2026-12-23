@use('App\Support\LocalizedUrl')

@php
    $input = 'mt-1.5 block w-full rounded-lg bg-white px-4.5 py-3.5 text-lg/normal text-ink placeholder:text-[#6d767b]';
@endphp

<div>
    @if ($sent)
        <div role="status" class="rounded-lg bg-white p-7 text-ink">
            <p class="text-subheading">{{ __('site.contact.sent_heading') }}</p>
            <p class="mt-3">{{ __('site.contact.sent_text') }}</p>
        </div>
    @else
        <form wire:submit="submit" novalidate class="grid gap-5">
            <x-honeypot livewire-model="extraFields" />

            <div>
                <label for="review-website" class="font-medium">{{ __('site.contact.website') }}</label>
                <input
                    id="review-website"
                    type="text"
                    inputmode="url"
                    autocapitalize="none"
                    spellcheck="false"
                    placeholder="{{ __('site.contact.website_placeholder') }}"
                    wire:model="website"
                    class="{{ $input }}"
                    @error('website') aria-invalid="true" aria-describedby="review-website-error" @enderror
                />
                <x-site.field-error field="website" id="review-website-error" />
            </div>

            <div>
                <label for="review-contact" class="font-medium">{{ __('site.contact.contact') }}</label>
                <input
                    id="review-contact"
                    type="text"
                    autocapitalize="none"
                    spellcheck="false"
                    required
                    wire:model="contact"
                    class="{{ $input }}"
                    @error('contact') aria-invalid="true" aria-describedby="review-contact-error" @enderror
                />
                <x-site.field-error field="contact" id="review-contact-error" />
            </div>

            <div>
                <label for="review-message" class="font-medium">{{ __('site.contact.message') }}</label>
                <textarea
                    id="review-message"
                    rows="3"
                    wire:model="message"
                    class="{{ $input }}"
                    @error('message') aria-invalid="true" aria-describedby="review-message-error" @enderror
                ></textarea>
                <x-site.field-error field="message" id="review-message-error" />
            </div>

            <div>
                <label class="flex items-start gap-3 text-base text-[#b9c0c4]">
                    <input
                        type="checkbox"
                        required
                        wire:model="terms"
                        class="mt-0.5 size-5 shrink-0 accent-white"
                        @error('terms') aria-invalid="true" aria-describedby="review-terms-error" @enderror
                    />
                    <span>
                        {{ __('site.contact.terms') }}
                        <a href="{{ LocalizedUrl::to('privacy') }}" target="_blank" class="text-white underline underline-offset-4">{{ __('site.footer.privacy') }}</a>
                    </span>
                </label>
                <x-site.field-error field="terms" id="review-terms-error" />
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="cursor-pointer justify-self-start rounded-lg bg-white px-6.5 py-3.5 text-[1.0625rem]/normal font-bold text-ink hover:bg-[#e6e6e6] disabled:opacity-70"
            >
                <span wire:loading.remove>{{ __('site.contact.submit') }}</span>
                <span wire:loading>{{ __('site.contact.sending') }}</span>
            </button>
        </form>
    @endif
</div>
