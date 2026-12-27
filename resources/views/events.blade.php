@php
    $isEnglish = app()->getLocale() === 'en';
    $linkClass = 'underline decoration-stone-400 underline-offset-4 hover:decoration-stone-800';
    $canonical = $isEnglish ? route('events.en') : route('events.nl');

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => __('pages.events.heading'),
        'url' => $canonical,
        'inLanguage' => $isEnglish ? 'en' : 'nl-BE',
        'author' => ['@id' => url('/') . '#person'],
    ];
@endphp

<x-layouts.app :title="__('pages.events.title')" :description="__('pages.events.description')"
    :canonical="$canonical" :nl-url="route('events.nl')" :en-url="route('events.en')" :schema="$schema">
    <h1 class="text-4xl font-semibold tracking-tight text-stone-900">{{ __('pages.events.heading') }}</h1>
    <p class="mt-2 text-lg text-stone-500">{{ __('pages.events.intro') }}</p>

    @if ($events->isEmpty())
        <p class="mt-10 text-stone-500">{{ __('pages.events.empty') }}</p>
    @else
        <div x-data="{ filter: 'all' }" class="mt-10">
            <div class="flex flex-wrap gap-2" role="group">
                @foreach (['all', 'tech-meet', 'event'] as $filter)
                    <button type="button" x-on:click="filter = '{{ $filter }}'"
                        x-bind:aria-pressed="(filter === '{{ $filter }}').toString()"
                        x-bind:class="filter === '{{ $filter }}' ? 'bg-stone-900 text-white border-stone-900' :
                            'bg-white text-stone-600 hover:text-stone-900 border-stone-300'"
                        class="rounded-full border px-3 py-1 text-sm">{{ __('pages.events.filter.' . $filter) }}</button>
                @endforeach
            </div>

            <ol class="mt-8 space-y-6">
                @foreach ($events as $event)
                    @php
                        $dateLabel = $event->held_on?->locale(app()->getLocale())->translatedFormat('j F Y');
                    @endphp
                    <li x-show="filter === 'all' || filter === '{{ $event->type->value }}'">
                        <article class="rounded-lg border border-stone-200 bg-white p-5">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-stone-500">
                                <span class="rounded-full bg-stone-100 px-2.5 py-0.5 text-stone-600">
                                    {{ $event->type->label() }}</span>
                                @if ($dateLabel)
                                    <time datetime="{{ $event->held_on->toDateString() }}">{{ $dateLabel }}</time>
                                @endif
                                @if ($event->location)
                                    <span>{{ $event->location }}</span>
                                @endif
                            </div>

                            <h2 class="mt-3 text-lg font-semibold text-stone-900">
                                @if ($event->url)
                                    <a href="{{ $event->url }}" target="_blank" rel="noopener"
                                        class="{{ $linkClass }}">{{ $event->title }}</a>
                                @else
                                    {{ $event->title }}
                                @endif
                            </h2>

                            @if ($event->organizer_name)
                                <p class="mt-1 text-sm text-stone-500">
                                    @if ($event->organizer_url)
                                        {!! __('pages.events.organizer', [
                                            'name' =>
                                                '<a href="' .
                                                e($event->organizer_url) .
                                                '" target="_blank" rel="noopener" class="' .
                                                $linkClass .
                                                '">' .
                                                e($event->organizer_name) .
                                                '</a>',
                                        ]) !!}
                                    @else
                                        {{ __('pages.events.organizer', ['name' => $event->organizer_name]) }}
                                    @endif
                                </p>
                            @endif

                            @if ($event->localizedDescription())
                                <p class="mt-3 text-sm leading-relaxed">{{ $event->localizedDescription() }}</p>
                            @endif

                            @if ($event->people)
                                <p class="mt-4 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm">
                                    <span class="text-stone-500">{{ __('pages.events.with') }}</span>
                                    @foreach ($event->people as $person)
                                        @if (! empty($person['linkedin_url']))
                                            <a href="{{ $person['linkedin_url'] }}" target="_blank" rel="noopener"
                                                class="rounded-full border border-stone-300 px-2.5 py-0.5 hover:border-stone-800">{{ $person['name'] }}
                                                <span aria-hidden="true">↗</span></a>
                                        @else
                                            <span
                                                class="rounded-full border border-stone-200 px-2.5 py-0.5">{{ $person['name'] }}</span>
                                        @endif
                                    @endforeach
                                </p>
                            @endif

                            @if ($event->links)
                                <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                                    <span class="text-stone-500">{{ __('pages.events.links') }}</span>
                                    @foreach ($event->links as $link)
                                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener"
                                            class="{{ $linkClass }}">{{ $link['label'] }}</a>
                                    @endforeach
                                </p>
                            @endif
                        </article>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif
</x-layouts.app>
