@props(['title' => 'Admin', 'guest' => false])
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | Admin</title>
    <link rel="icon" href="{{ asset('/favicon.svg') }}" type="image/svg+xml">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-stone-50 text-stone-800">
    @unless ($guest)
        <header class="border-b border-stone-200 bg-white">
            <nav class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-6 py-4 text-sm">
                <div class="flex items-center gap-6">
                    <span class="font-semibold text-stone-900">René Ruts · Admin</span>
                    <a href="{{ route('admin.projects.index') }}" @class([
                        'hover:text-stone-900',
                        'font-semibold text-stone-900' => request()->routeIs('admin.projects.*'),
                        'text-stone-600' => ! request()->routeIs('admin.projects.*'),
                    ])>Projects</a>
                    <a href="{{ route('admin.events.index') }}" @class([
                        'hover:text-stone-900',
                        'font-semibold text-stone-900' => request()->routeIs('admin.events.*'),
                        'text-stone-600' => ! request()->routeIs('admin.events.*'),
                    ])>Events</a>
                </div>

                <div class="flex items-center gap-6">
                    <a href="{{ route('home.nl') }}" target="_blank" rel="noopener"
                        class="text-stone-600 hover:text-stone-900">View site ↗</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-stone-600 hover:text-stone-900">Log out</button>
                    </form>
                </div>
            </nav>
        </header>
    @endunless

    <main class="mx-auto max-w-4xl px-6 py-10">
        @if (session('status'))
            <div role="status"
                class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}</div>
        @endif

        {{ $slot }}
    </main>
</body>

</html>
