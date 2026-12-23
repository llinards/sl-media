@use('App\Livewire\Projects\Edit')
@use('App\Support\LocalizedUrl')

@php
    $isPublished = $project?->is_published ?? false;

    $textFields = [
        'summary' => ['Summary', 'One or two sentences under the name. Google can show them too.', 3],
        'industry' => ['Industry', 'For example, Tourism.', 1],
        'deliverables' => ['Project type', 'For example, Website and Shopify store.', 1],
        'solution' => ['What was done', 'The main text of the project page.', 7],
    ];

    $imageFields = [
        'desktop' => ['Computer', 'Needed to publish. The top of the page, up to 1600 × 4000 pixels.'],
        'mobile' => ['Phone', 'Optional. One screen, 780 × 1688 pixels.'],
        'before' => ['Old website', 'Optional. Adds the before and after slider.'],
    ];
@endphp

<div class="mx-auto w-full max-w-4xl">
    <flux:link :href="route('dashboard')" variant="subtle" class="text-sm" wire:navigate>All projects</flux:link>
    <div class="mt-3 flex flex-wrap items-center gap-3">
        <flux:heading size="xl" level="1">{{ $project?->name ?? 'New project' }}</flux:heading>
        @if ($project)
            <flux:badge size="sm" :color="$isPublished ? 'green' : null">{{ $isPublished ? 'Published' : 'Draft' }}</flux:badge>
        @endif
    </div>

    @if ($errors->isNotEmpty())
        <flux:callout variant="danger" icon="exclamation-triangle" class="mt-6" heading="Not saved yet. Please check:">
            <flux:callout.text>
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </flux:callout.text>
        </flux:callout>
    @endif

    <form wire:submit="save">
        <section class="grid items-start gap-6 py-8 sm:grid-cols-2">
            <flux:input wire:model="name" label="Name" />
            <flux:input wire:model="url" label="Website address" placeholder="https://" inputmode="url" />
            <flux:color-picker
                wire:model="color"
                dropper
                label="Colour"
                description:trailing="The client's main colour. Choose a dark one, because the text on it is white."
            />
            <flux:select
                wire:model="service"
                variant="listbox"
                label="Service page"
                description:trailing="The project is also shown there as an example."
            >
                <flux:select.option value="">None</flux:select.option>
                @foreach ($services as $option)
                    <flux:select.option :value="$option">{{ __("services.{$option}.name", locale: 'en') }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:field class="sm:col-span-2">
                <flux:label>Technologies</flux:label>
                <flux:pillbox wire:model="technologies" variant="combobox" multiple placeholder="Choose or type a new one">
                    <x-slot name="input">
                        <flux:pillbox.input wire:model="newTechnology" placeholder="Choose or type a new one" />
                    </x-slot>
                    @foreach ($knownTechnologies as $technology)
                        <flux:pillbox.option wire:key="{{ $technology }}" :value="$technology">{{ $technology }}</flux:pillbox.option>
                    @endforeach
                    <flux:pillbox.option.create wire:click="addTechnology" min-length="2">
                        Add "<span wire:text="newTechnology"></span>"
                    </flux:pillbox.option.create>
                </flux:pillbox>
                <flux:error name="technologies" />
            </flux:field>
        </section>

        <flux:separator variant="subtle" />

        <section class="py-8">
            <flux:heading size="lg" level="2">Texts</flux:heading>
            <flux:tab.group class="mt-4">
                <flux:tabs wire:model="language">
                    @foreach (Edit::LANGUAGES as $code => $languageName)
                        <flux:tab :name="$code">{{ $languageName }}</flux:tab>
                    @endforeach
                </flux:tabs>
                @foreach (Edit::LANGUAGES as $code => $languageName)
                    <flux:tab.panel :name="$code" class="grid gap-6">
                        @foreach ($textFields as $field => [$label, $hint, $rows])
                            <flux:field>
                                <flux:label>{{ $label }}</flux:label>
                                @if ($rows === 1)
                                    <flux:input wire:model="texts.{{ $field }}.{{ $code }}" lang="{{ $code }}" />
                                @else
                                    <flux:textarea wire:model="texts.{{ $field }}.{{ $code }}" lang="{{ $code }}" :rows="$rows" />
                                @endif
                                <flux:error name="texts.{{ $field }}.{{ $code }}" />
                                <flux:description>{{ $hint }}</flux:description>
                            </flux:field>
                        @endforeach
                    </flux:tab.panel>
                @endforeach
            </flux:tab.group>
        </section>

        <flux:separator variant="subtle" />

        <section class="py-8">
            <flux:heading size="lg" level="2">Images</flux:heading>
            <flux:text class="mt-1">PNG, JPG or WebP, up to 10 MB. Larger images are made smaller, and long ones keep their top part.</flux:text>
            <div class="mt-6 grid items-start gap-6 sm:grid-cols-3">
                @foreach ($imageFields as $variant => [$label, $hint])
                    @php
                        $upload = $uploads[$variant];
                        $preview = $upload ? $upload->temporaryUrl() : ($images[$variant] ? $project->imageUrl($variant) : null);
                    @endphp
                    <flux:field wire:key="image-{{ $variant }}-{{ $preview ? 'filled' : 'empty' }}">
                        <flux:label>{{ $label }}</flux:label>
                        @if ($preview)
                            <div class="relative h-52 overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
                                <img src="{{ $preview }}" alt="" @class(['w-full' => $variant !== 'mobile', 'mx-auto w-24' => $variant === 'mobile']) />
                                <flux:button
                                    wire:click="removeImage('{{ $variant }}')"
                                    size="sm"
                                    icon="trash"
                                    class="absolute! right-2 bottom-2"
                                >Remove</flux:button>
                            </div>
                        @else
                            <flux:file-upload wire:model="uploads.{{ $variant }}" accept="image/png,image/jpeg,image/webp">
                                <flux:file-upload.dropzone heading="Choose an image" text="or drop it here" with-progress class="h-52" />
                            </flux:file-upload>
                        @endif
                        <flux:error name="uploads.{{ $variant }}" />
                        <flux:description>{{ $hint }}</flux:description>
                    </flux:field>
                @endforeach
            </div>
        </section>

        <div class="sticky bottom-0 z-20 -mx-2 flex flex-wrap items-center gap-3 border-t border-zinc-200 bg-white px-2 py-4 dark:border-zinc-700 dark:bg-zinc-800">
            @if ($isPublished)
                <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="uploads">Save</flux:button>
                <flux:button wire:click="unpublish" wire:loading.attr="disabled" wire:target="uploads">Hide from visitors</flux:button>
            @else
                <flux:button wire:click="publish" variant="primary" wire:loading.attr="disabled" wire:target="uploads">Publish</flux:button>
                <flux:button type="submit" wire:loading.attr="disabled" wire:target="uploads">Save draft</flux:button>
            @endif
            @if ($project)
                <flux:button :href="LocalizedUrl::to('projects.show', $project, 'lv')" target="_blank" variant="ghost" icon:trailing="arrow-top-right-on-square">
                    {{ $isPublished ? 'Open page' : 'Preview saved draft' }}
                </flux:button>
                <flux:spacer />
                <flux:modal.trigger name="delete-project">
                    <flux:button variant="ghost" icon="trash">Delete</flux:button>
                </flux:modal.trigger>
            @endif
        </div>
    </form>

    @if ($project)
        <flux:modal name="delete-project" class="max-w-md">
            <flux:heading size="lg">Delete {{ $project->name }}?</flux:heading>
            <flux:text class="mt-2">The project, its texts and its images are removed for good. To only take it off the site, hide it instead.</flux:text>
            <div class="mt-6 flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Keep it</flux:button>
                </flux:modal.close>
                <flux:button wire:click="delete" variant="danger">Delete project</flux:button>
            </div>
        </flux:modal>
    @endif
</div>
