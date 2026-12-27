@php
    $isEnglish = app()->getLocale() === 'en';
    $canonical = $isEnglish ? route('projects.en') : route('projects.nl');

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => __('pages.projects.heading'),
        'url' => $canonical,
        'inLanguage' => $isEnglish ? 'en' : 'nl-BE',
        'author' => ['@id' => url('/') . '#person'],
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $projects
                ->values()
                ->map(fn ($project, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $project->title,
                    'url' => $isEnglish
                        ? route('projects.show.en', $project->slug)
                        : route('projects.show.nl', $project->slug),
                ])
                ->all(),
        ],
    ];
@endphp

<x-layouts.app :title="__('pages.projects.title')" :description="__('pages.projects.description')"
    :canonical="$canonical" :nl-url="route('projects.nl')" :en-url="route('projects.en')" :schema="$schema"
    :wide="true">
    <h1 class="text-4xl font-semibold tracking-tight text-stone-900">{{ __('pages.projects.heading') }}</h1>
    <p class="mt-2 text-lg text-stone-500">{{ __('pages.projects.intro') }}</p>

    @if ($projects->isEmpty())
        <p class="mt-10 text-stone-500">{{ __('pages.projects.empty') }}</p>
    @else
        <ul class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach ($projects as $project)
                @php
                    $showUrl = $isEnglish
                        ? route('projects.show.en', $project->slug)
                        : route('projects.show.nl', $project->slug);
                @endphp
                <li>
                    <a href="{{ $showUrl }}"
                        class="group block rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-stone-900">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-lg"
                            style="background-image: {{ $project->theme->gradient() }}">
                            @if ($project->imageUrl())
                                <img src="{{ $project->imageUrl() }}" alt="" loading="lazy"
                                    class="h-full w-full object-contain p-6">
                            @else
                                <span
                                    class="flex h-full items-center justify-center p-6 text-center text-2xl font-semibold text-white">{{ $project->title }}</span>
                            @endif

                            {{-- Desktop: title and link fade in on hover/focus. --}}
                            <div
                                class="absolute inset-0 hidden flex-col justify-end bg-white/80 p-8 opacity-0 backdrop-blur-[2px] transition-opacity duration-200 group-hover:opacity-100 group-focus-visible:opacity-100 md:flex">
                                <span class="text-2xl font-semibold text-stone-900">{{ $project->title }}</span>
                                <span class="mt-4 inline-flex items-center gap-1 text-stone-900 underline underline-offset-4">
                                    {{ __('pages.projects.read_more') }} <span aria-hidden="true">›</span>
                                </span>
                            </div>
                        </div>

                        {{-- Mobile / touch: no hover, so show a caption instead. --}}
                        <div class="mt-3 md:hidden">
                            <span class="block text-lg font-semibold text-stone-900">{{ $project->title }}</span>
                            <span class="text-sm text-stone-700 underline underline-offset-4">
                                {{ __('pages.projects.read_more') }} <span aria-hidden="true">›</span>
                            </span>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>
