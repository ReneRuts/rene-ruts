@php
    $isEnglish = app()->getLocale() === 'en';
    $showRoute = $isEnglish ? 'projects.show.en' : 'projects.show.nl';
    $canonical = route($showRoute, $project->slug);
    $indexUrl = $isEnglish ? route('projects.en') : route('projects.nl');

    $description = $project->localizedDescription();
    $paragraphs = $project->localizedParagraphs();
    $highlights = $project->localizedHighlights();
    $tags = $project->tags ?? [];
    $imageUrl = $project->imageUrl();
    $host = $project->url ? parse_url($project->url, PHP_URL_HOST) : null;

    $accent = $project->theme->accent();
    $light = $project->theme->isLight();

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        'name' => $project->title,
        'url' => $canonical,
        'inLanguage' => $isEnglish ? 'en' : 'nl-BE',
        'author' => ['@id' => url('/') . '#person'],
    ];

    if ($description) {
        $schema['description'] = $description;
    }

    if ($imageUrl) {
        $schema['image'] = url($imageUrl);
    }

    if ($project->year) {
        $schema['dateCreated'] = (string) $project->year;
    }

    if ($project->url) {
        $schema['sameAs'] = $project->url;
    }
@endphp

<x-layouts.app :title="$project->title . ' | René Ruts'" :description="$description ?? __('pages.projects.description')"
    :canonical="$canonical" :nl-url="route('projects.show.nl', $project->slug)"
    :en-url="route('projects.show.en', $project->slug)" :schema="$schema" :wide="true">
    <a href="{{ $indexUrl }}" class="text-sm text-stone-500 hover:text-stone-900">← {{ __('pages.projects.back') }}</a>

    {{-- Header panel in the project's own gradient; the image overlaps its bottom edge. --}}
    <section @class([
        'mt-4 rounded-3xl px-6 pt-10 md:px-12 md:pt-14',
        'pb-10 md:pb-14' => ! $imageUrl,
    ]) style="background-image: {{ $project->theme->gradient() }}">
        <div @class(['text-stone-900' => $light, 'text-white' => ! $light])>
            @if ($tags)
                <ul class="flex flex-wrap gap-2 text-xs">
                    @foreach ($tags as $tag)
                        <li @class([
                            'rounded-full px-3 py-1',
                            'bg-stone-900/10' => $light,
                            'bg-white/20' => ! $light,
                        ])>{{ $tag }}</li>
                    @endforeach
                </ul>
            @endif

            <h1 class="mt-4 break-words text-5xl font-semibold tracking-tight md:text-7xl">{{ $project->title }}</h1>
        </div>

        @if ($imageUrl)
            <div class="relative mx-auto -mb-16 mt-10 max-w-3xl md:-mb-24">
                <img src="{{ $imageUrl }}" alt="{{ $project->title }}" class="w-full drop-shadow-2xl">
            </div>
        @endif
    </section>

    <div @class([
        'grid gap-12 lg:grid-cols-[minmax(0,1fr)_18rem]',
        'mt-28 md:mt-36' => $imageUrl,
        'mt-14' => ! $imageUrl,
    ])>
        <div>
            @if ($paragraphs)
                <span class="block h-1 w-8 rounded-full" style="background-color: {{ $accent }}"></span>
                <h2 class="mt-4 text-3xl font-semibold tracking-tight text-stone-900">{{ __('pages.projects.about') }}</h2>

                <div class="mt-5 max-w-prose space-y-4 leading-relaxed">
                    @foreach ($paragraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            @endif

            @if ($highlights)
                <div class="mt-14">
                    <span class="block h-1 w-8 rounded-full" style="background-color: {{ $accent }}"></span>
                    <h2 class="mt-4 text-3xl font-semibold tracking-tight text-stone-900">{{ __('pages.projects.did') }}
                    </h2>

                    <ol class="mt-6 divide-y divide-stone-200 border-y border-stone-200">
                        @foreach ($highlights as $highlight)
                            <li class="flex gap-5 py-4">
                                <span class="w-8 shrink-0 font-mono text-sm tabular-nums"
                                    style="color: {{ $accent }}">{{ sprintf('%02d', $loop->iteration) }}</span>
                                <span>{{ $highlight }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </div>

        @if ($project->url || $project->repository_url || $project->year)
            <aside class="self-start lg:sticky lg:top-8">
                <div class="rounded-2xl border border-stone-200 bg-white p-6">
                    <span class="block h-1 w-8 rounded-full" style="background-color: {{ $accent }}"></span>
                    <h2 class="mt-4 text-lg font-semibold text-stone-900">{{ __('pages.projects.visit_project') }}</h2>

                    @if ($project->url)
                        <a href="{{ $project->url }}" target="_blank" rel="noopener"
                            class="mt-4 flex items-center justify-between gap-3 rounded-lg px-4 py-3 text-sm font-medium text-white hover:opacity-90"
                            style="background-color: {{ $accent }}">
                            <span class="truncate">{{ __('pages.projects.go_to', ['host' => $host]) }}</span>
                            <span aria-hidden="true">↗</span>
                        </a>
                    @endif

                    @if ($project->repository_url)
                        <a href="{{ $project->repository_url }}" target="_blank" rel="noopener"
                            class="mt-3 block text-sm text-stone-700 underline decoration-stone-400 underline-offset-4 hover:decoration-stone-800">{{ __('pages.projects.source') }}
                            ↗</a>
                    @endif

                    @if ($project->year)
                        <dl class="mt-6 border-t border-stone-200 pt-4 text-sm">
                            <dt class="text-stone-500">{{ __('pages.projects.year') }}</dt>
                            <dd class="mt-1 font-medium text-stone-900">{{ $project->year }}</dd>
                        </dl>
                    @endif

                    @if ($tags)
                        <div class="mt-4 border-t border-stone-200 pt-4 text-sm">
                            <p class="text-stone-500">{{ __('pages.projects.built_with') }}</p>
                            <ul class="mt-2 flex flex-wrap gap-2">
                                @foreach ($tags as $tag)
                                    <li class="rounded-full bg-stone-100 px-2.5 py-0.5 text-xs text-stone-600">
                                        {{ $tag }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </aside>
        @endif
    </div>

    @if ($next)
        <a href="{{ route($showRoute, $next->slug) }}"
            class="group mt-20 flex items-center justify-between gap-6 rounded-2xl border border-stone-200 bg-white px-6 py-6 hover:border-stone-900">
            <span>
                <span class="block text-xs uppercase tracking-wide text-stone-500">{{ __('pages.projects.next') }}</span>
                <span class="mt-1 block text-2xl font-semibold text-stone-900">{{ $next->title }}</span>
            </span>
            <span class="text-2xl transition-transform group-hover:translate-x-1" aria-hidden="true">→</span>
        </a>
    @endif
</x-layouts.app>