<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title') | Clean Water</title>
        @vite('resources/css/app.css')
    </head>
    <body class="flex min-h-screen flex-col bg-water-light font-poppins text-[length:clamp(1rem,2.22vw,1.5rem)] text-water-ink">
        <header class="flex min-h-[3em] flex-wrap border-b border-[#cdd4e6] min-[561px]:flex-nowrap min-[561px]:gap-[1.5em] min-[561px]:pr-[.625em]">
            <a href="{{ route('dashboard') }}"
                class="flex min-h-[2.9375em] w-[8.8125em] shrink-0 items-center justify-center gap-[.16em]
                       bg-water-navy bg-water-waves uppercase tracking-[-.025em] text-water-cyan
                       focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-3px]">
                Clean <strong>Water</strong>
            </a>

            <nav aria-label="Main navigation"
                class="flex flex-[1_0_100%] flex-wrap items-center gap-x-[1.125em] gap-y-[.75em] whitespace-nowrap
                       px-[1.25em] py-[.625em] min-[561px]:flex-1 min-[561px]:flex-nowrap min-[561px]:gap-[1.5em] min-[561px]:p-0">
                <span class="text-[.875em] font-semibold">Blogs</span>
                <a href="{{ route('profile.edit') }}"
                    @if (request()->routeIs('profile.edit')) aria-current="page" @endif
                    class="relative text-[.875em] font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]
                           min-[561px]:ml-auto aria-[current=page]:after:absolute aria-[current=page]:after:inset-x-[.2em]
                           aria-[current=page]:after:bottom-[-.25em] aria-[current=page]:after:h-0.5 aria-[current=page]:after:bg-water-cyan">
                    Account
                </a>
                <span class="text-[.875em] font-semibold">Yearly Recap</span>
                <button type="button" disabled
                    class="inline-flex min-h-[3.2em] min-w-[10.4em] items-center justify-center rounded-[.85em]
                           border border-transparent bg-water-cyan px-[1.25em] py-[.3em] text-[.6875em] font-normal uppercase leading-tight
                           min-[561px]:ml-[-1.05em]">
                    Donate now
                </button>
            </nav>
        </header>

        <main class="flex-1 pt-[.625em] pb-[2.625em]">
            @yield('content')
        </main>

        <footer class="flex min-h-[3.75em] items-center border-t border-[#90a7bf] bg-water-navy text-water-light">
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
