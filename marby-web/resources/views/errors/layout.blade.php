{{-- Standalone error page: no database calls, so it still works when the database is down. --}}
<!DOCTYPE html>
<html lang="en-PH">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#e11f26">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @if (is_file(public_path('build/manifest.json')) || is_file(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="flex min-h-screen items-center justify-center bg-marby-light px-6 py-16 text-center">
    <main class="max-w-lg">
        <a href="{{ url('/') }}" class="inline-block">
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" width="96" height="96" class="mx-auto h-24 w-auto">
        </a>
        <p class="eyebrow mt-8">Error @yield('code')</p>
        <h1 class="mt-3 text-4xl font-semibold sm:text-5xl">@yield('heading')</h1>
        <p class="mt-4 text-marby-muted">@yield('message')</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            @hasSection('action')
                @yield('action')
            @else
                <a href="{{ url('/') }}" class="btn-marby">Back to homepage</a>
            @endif
        </div>
    </main>
</body>
</html>
