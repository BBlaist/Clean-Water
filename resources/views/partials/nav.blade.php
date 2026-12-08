<nav aria-label="Main navigation" class="bg-[#E3EBFF] font-sans antialiased">
    <div class="flex flex-col md:flex-row">
        <a href="{{ route('home') }}" aria-label="Clean Water home" class="flex h-14 w-fit shrink-0">
            <x-application-logo class="h-full w-auto object-cover" />
        </a>

        <div class="flex flex-1 flex-wrap items-center gap-x-4 gap-y-2 px-4 py-2 text-sm font-bold text-[#053755]
                    md:px-6 md:py-0 lg:gap-x-8 lg:px-8 lg:text-lg">
            <a href="{{ route('projects') }}" class="hover:underline">Projects</a>

            @auth
                <a href="{{ route('profile.edit') }}"
                   @if (request()->routeIs('profile.edit')) aria-current="page" @endif
                   class="hover:underline md:ml-auto aria-[current=page]:underline aria-[current=page]:underline-offset-4">
                    Account
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="whitespace-nowrap rounded-lg border border-[#053755] px-3 py-1 hover:bg-white md:ml-auto">
                    Log in / Register
                </a>
            @endauth

            <a href="{{ route('year-overview') }}" class="whitespace-nowrap hover:underline">Yearly Recap</a>

            <a href="#"
               class="whitespace-nowrap rounded-xl bg-[#33c1d9] px-6 py-2 font-medium uppercase transition hover:bg-[#2aaec6]">
                Donate now
            </a>
        </div>
    </div>
</nav>
