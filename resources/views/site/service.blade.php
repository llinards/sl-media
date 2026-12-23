@use('App\Support\LocalizedUrl')
@use('App\Support\StructuredData')

<x-layouts.main
    :title="$content['title']"
    :description="$content['description']"
    :structured-data="StructuredData::service($content['name'], $content['description'], LocalizedUrl::to('services.'.$service))"
>
    <div class="site-container grid items-end gap-6.5 pt-8.5 pb-12 wide:grid-cols-[1.5fr_1fr] wide:gap-14 wide:pb-20">
        <h1 class="text-display text-balance">{{ $content['name'] }}</h1>
        <div>
            <p class="mb-6 max-w-[26em] text-xl/normal text-soft">{{ $content['lead'] }}</p>
            <x-site.button href="#contact">{{ $content['cta'] }}</x-site.button>
        </div>
    </div>

    @if ($projects->isNotEmpty())
        <section>
            <h2 class="site-container pb-8 text-heading text-balance wide:pb-12">{{ $content['projects'] }}</h2>
            <x-site.project-blocks :$projects heading="h3" />
        </section>
    @endif

    <x-site.project-story :heading="$content['reason']['heading']" :text="$content['reason']['text']" />

    <section class="site-container pt-16 wide:pt-25">
        <h2 class="text-heading text-balance">{{ $content['features']['heading'] }}</h2>
        <dl class="grid gap-x-14 gap-y-9 pt-9 wide:grid-cols-3 wide:gap-y-12 wide:pt-13">
            @foreach ($content['features']['items'] as $feature)
                <div>
                    <dt class="text-2xl/tight font-extrabold tracking-tight">{{ $feature['title'] }}</dt>
                    <dd class="mt-2.5 max-w-[24em] text-soft">{{ $feature['text'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="site-container grid gap-9 pt-16 wide:grid-cols-[1fr_1.5fr] wide:gap-x-17.5 wide:pt-25">
        <h2 class="text-heading text-balance">{{ $content['steps']['heading'] }}</h2>
        <ol class="grid gap-8">
            @foreach ($content['steps']['items'] as $step)
                <li class="grid grid-cols-[3.25rem_1fr]">
                    <span aria-hidden="true" class="text-subheading">{{ $loop->iteration }}</span>
                    <div>
                        <h3 class="pt-1 text-2xl/tight font-extrabold tracking-tight">{{ $step['title'] }}</h3>
                        <p class="mt-2 max-w-[30em] text-xl/normal text-soft">{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="site-container grid gap-9 py-16 wide:grid-cols-[1fr_1.5fr] wide:gap-x-17.5 wide:py-25">
        <h2 class="text-heading text-balance">{{ $content['questions']['heading'] }}</h2>
        <div class="grid gap-9">
            @foreach ($content['questions']['items'] as $question)
                <div>
                    <h3 class="text-2xl/tight font-extrabold tracking-tight text-balance">{{ $question['title'] }}</h3>
                    <p class="mt-2 max-w-[34em] text-xl/normal text-soft">{{ $question['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.main>
