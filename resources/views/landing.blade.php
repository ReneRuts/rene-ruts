<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
@php
    $linkClass = 'underline decoration-stone-400 underline-offset-4 hover:decoration-stone-800';
    $github = 'https://github.com/ReneRuts';
    $linkedin = 'https://www.linkedin.com/in/René-Ruts';
    $mail = 'rene.ruts2@gmail.com';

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
                'email' => 'mailto:' . $mail,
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

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ __('landing.title') }}</title>
    <meta name="description" content="{{ __('landing.description') }}">
    <meta name="author" content="René Ruts">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#fafaf9">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="icon" href="{{ asset('/favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('/favicon.ico') }}" sizes="48x48">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="alternate" hreflang="nl" href="{{ route('home.nl') }}">
    <link rel="alternate" hreflang="en" href="{{ route('home.en') }}">
    <link rel="alternate" hreflang="x-default" href="{{ route('home.nl') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="René Ruts">
    <meta property="og:title" content="{{ __('landing.title') }}">
    <meta property="og:description" content="{{ __('landing.description') }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="{{ $locale === 'en' ? 'en_GB' : 'nl_BE' }}">
    <meta property="og:locale:alternate" content="{{ $locale === 'en' ? 'nl_BE' : 'en_GB' }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="512">
    <meta property="og:image:alt" content="{{ __('landing.title') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ __('landing.title') }}">
    <meta name="twitter:description" content="{{ __('landing.description') }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-stone-50 text-stone-800">
    <header class="border-b border-stone-200 bg-white">
        <nav class="mx-auto flex max-w-3xl items-center justify-between px-6 py-4">
            <a href="{{ app()->getLocale() === 'en' ? route('home.en') : route('home.nl') }}"
                class="font-semibold text-stone-900 flex items-center"><img class="h-12 w-12"
                    src="{{ asset('favicon.svg') }}" alt="Logo" />René
                Ruts</a>

            <div class="flex items-center gap-5 text-sm">
                <a href="{{ $github }}" target="_blank" rel="noopener"
                    class="text-stone-600 hover:text-stone-900">{{ __('landing.github') }}</a>
                <a href="{{ $linkedin }}" target="_blank" rel="noopener"
                    class="text-stone-600 hover:text-stone-900">{{ __('landing.linkedin') }}</a>

                <span class="h-4 w-px bg-stone-300" aria-hidden="true"></span>

                <div class="flex gap-2">
                    <a href="{{ route('home.nl') }}" hreflang="nl" @class([
                        'hover:text-stone-900',
                        'font-semibold text-stone-900' => app()->getLocale() === 'nl',
                        'text-stone-500' => app()->getLocale() !== 'nl',
                    ])>NL</a>
                    <a href="{{ route('home.en') }}" hreflang="en" @class([
                        'hover:text-stone-900',
                        'font-semibold text-stone-900' => app()->getLocale() === 'en',
                        'text-stone-500' => app()->getLocale() !== 'en',
                    ])>EN</a>
                </div>
            </div>
        </nav>
    </header>
    <main class="mx-auto w-full max-w-3xl flex-1 px-6 py-16">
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
                    'mail' => '<a href="mailto:' . $mail . '" class="' . $linkClass . '">' . $mail . '</a>',
                ]) !!}
            </p>
        </div>
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div
            class="mx-auto flex max-w-3xl flex-col gap-3 px-6 py-6 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} René Ruts.</p>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ $github }}" target="_blank" rel="noopener"
                    class="hover:text-stone-900">{{ __('landing.github') }}</a>
                <a href="{{ $linkedin }}" target="_blank" rel="noopener"
                    class="hover:text-stone-900">{{ __('landing.linkedin') }}</a>
                <a href="mailto:{{ $mail }}" class="hover:text-stone-900">{{ $mail }}</a>
            </div>
        </div>
    </footer>

</body>

</html>
