@php
    $linkClass = 'underline decoration-stone-400 underline-offset-4 hover:decoration-stone-800';
    $github = 'https://github.com/ReneRuts';
    $linkedin = 'https://www.linkedin.com/in/ren%C3%A9-ruts/';

    $locale = app()->getLocale();
    $canonical = $locale === 'en' ? route('home.en') : route('home.nl');
    $ogImage = asset('images/og-image.png');

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => url('/') . '#website',
                'url' => url('/'),
                'name' => 'René Ruts',
                'inLanguage' => ['nl-BE', 'en'],
            ],
            [
                '@type' => 'Person',
                '@id' => url('/') . '#person',
                'name' => 'René Ruts',
                'url' => url('/'),
                'jobTitle' => __('landing.role'),
                'description' => __('landing.description'),
                'image' => $ogImage,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Sint-Niklaas',
                    'addressCountry' => 'BE',
                ],
                'affiliation' => ['@type' => 'CollegeOrUniversity', 'name' => 'Howest'],
                'knowsAbout' => ['Cybersecurity', 'Web security', 'Web development', 'Websites'],
                'sameAs' => [$github, $linkedin],
            ],
        ],
    ];
@endphp

<x-layouts.app :title="__('landing.title')" :description="__('landing.description')" :canonical="$canonical"
    :nl-url="route('home.nl')" :en-url="route('home.en')" :schema="$schema">
    <h1 class="text-4xl font-semibold tracking-tight text-stone-900">René Ruts</h1>
    <p class="mt-2 text-lg text-stone-500">{{ __('landing.role') }}</p>

    <div class="mt-8 max-w-xl space-y-4 leading-relaxed">
        <p>{{ __('landing.study') }}</p>

        <p>
            {!! __('landing.project', [
                'site' =>
                    '<a href="https://dvdjb9100.be" target="_blank" rel="noopener" class="' . $linkClass . '">dvdjb9100.be</a>',
                'site2' =>
                    '<a href="https://airmanballooning.be" target="_blank" rel="noopener" class="' .
                    $linkClass .
                    '">airmanballooning.be</a>',
            ]) !!}
        </p>

        <p>{{ __('landing.services') }}</p>

        <p>
            {!! __('landing.contact', [
                'linkedin' => '<a href="' . $linkedin . '" target="_blank" rel="noopener" class="' . $linkClass . '">LinkedIn</a>',
            ]) !!}
        </p>
    </div>
</x-layouts.app>
