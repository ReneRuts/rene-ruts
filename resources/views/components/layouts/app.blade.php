@props(['title', 'description', 'canonical', 'nlUrl', 'enUrl', 'schema' => null, 'wide' => false])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
@php
    $locale = app()->getLocale();
    $container = $wide ? 'max-w-5xl' : 'max-w-3xl';
    $isEnglish = $locale === 'en';
    $github = 'https://github.com/ReneRuts';
    $linkedin = 'https://www.linkedin.com/in/ren%C3%A9-ruts/';
    $ogImage = asset('images/og-image.png');
    $homeUrl = $isEnglish ? route('home.en') : route('home.nl');

    $navigation = [
        [
            'label' => __('pages.nav.projects'),
            'url' => $isEnglish ? route('projects.en') : route('projects.nl'),
            'active' => request()->routeIs('projects.*'),
        ],
        [
            'label' => __('pages.nav.events'),
            'url' => $isEnglish ? route('events.en') : route('events.nl'),
            'active' => request()->routeIs('events.*'),
        ],
    ];
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="author" content="René Ruts">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#fafaf9">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="icon" href="{{ asset('/favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('/favicon.ico') }}" sizes="48x48">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="alternate" hreflang="nl" href="{{ $nlUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $enUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $nlUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="René Ruts">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="{{ $isEnglish ? 'en_GB' : 'nl_BE' }}">
    <meta property="og:locale:alternate" content="{{ $isEnglish ? 'nl_BE' : 'en_GB' }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="512">
    <meta property="og:image:alt" content="{{ $title }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    @if ($schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-stone-50 text-stone-800">
    <header class="border-b border-stone-200 bg-white">
        <nav class="mx-auto flex {{ $container }} flex-wrap items-center justify-between gap-x-5 gap-y-2 px-6 py-4">
            <a href="{{ $homeUrl }}" class="font-semibold text-stone-900 flex items-center"><img class="h-12 w-12"
                    src="{{ asset('favicon.svg') }}" alt="Logo" />René
                Ruts</a>

            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
                @foreach ($navigation as $item)
                    <a href="{{ $item['url'] }}" @class([
                        'hover:text-stone-900',
                        'font-semibold text-stone-900' => $item['active'],
                        'text-stone-600' => ! $item['active'],
                    ])
                        @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach

                <a href="{{ $github }}" target="_blank" rel="noopener"
                    class="text-stone-600 hover:text-stone-900">{{ __('landing.github') }}</a>
                <a href="{{ $linkedin }}" target="_blank" rel="noopener"
                    class="text-stone-600 hover:text-stone-900">{{ __('landing.linkedin') }}</a>

                <span class="h-4 w-px bg-stone-300" aria-hidden="true"></span>

                <div class="flex gap-2">
                    <a href="{{ $nlUrl }}" hreflang="nl" @class([
                        'hover:text-stone-900',
                        'font-semibold text-stone-900' => $locale === 'nl',
                        'text-stone-500' => $locale !== 'nl',
                    ])>NL</a>
                    <a href="{{ $enUrl }}" hreflang="en" @class([
                        'hover:text-stone-900',
                        'font-semibold text-stone-900' => $locale === 'en',
                        'text-stone-500' => $locale !== 'en',
                    ])>EN</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full {{ $container }} flex-1 px-6 py-16">
        {{ $slot }}
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div
            class="mx-auto flex {{ $container }} flex-col gap-3 px-6 py-6 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} René Ruts.</p>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ $github }}" target="_blank" rel="noopener"
                    class="hover:text-stone-900">{{ __('landing.github') }}</a>
                <a href="{{ $linkedin }}" target="_blank" rel="noopener"
                    class="hover:text-stone-900">{{ __('landing.linkedin') }}</a>
            </div>
        </div>
    </footer>
</body>

</html>
