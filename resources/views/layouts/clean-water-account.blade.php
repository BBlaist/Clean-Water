<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Clean Water</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://use.typekit.net/llc5tva.css">
</head>

<body class="flex min-h-screen flex-col bg-water-light font-poppins text-[length:clamp(1rem,2.22vw,1.5rem)] text-water-ink">
@include('partials.nav')

<main class="flex-1 pt-[.625em] pb-[2.625em]">
    @yield('content')
</main>

<footer class="min-h-[3.75em] border-t border-[#90a7bf] bg-water-navy">
    @if (request()->routeIs('profile.edit'))
        <div class="mx-auto w-[calc(100%_-_2.5em)] max-w-[35.25em] text-right min-[561px]:w-[calc(100%_-_3em)]">
            <a href="{{ route('profile.settings') }}"
               class="text-[.6875em] underline underline-offset-[.25em] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                Profile settings
            </a>
        </div>
    @endif
</footer>
</body>
</html>
