<nav class="bg-[#E3EBFF] font-sans antialiased">
    <div class="relative flex flex-col items-stretch md:h-14 md:flex-row">

        {{-- Logo block --}}
        <a href="{{ route('home') }}" class="flex h-12 shrink-0 self-start md:h-full">
            <x-nav-logo class="h-full w-auto object-cover"/>
        </a>

        {{-- Links --}}
        <div class="flex min-h-11 flex-1 items-center justify-between px-4 text-primary font-bold text-sm sm:text-base md:px-8 md:text-lg">

            {{-- Left --}}
            <div class="flex items-center gap-4 md:gap-8">
                <a href="{{ route('projects') }}" class="inline-flex min-h-11 items-center hover:underline">Projects</a>
            </div>

            {{-- Right --}}
            <div class="flex items-center gap-4 md:gap-8">
                @auth
                    <a href="{{ route('profile.edit') }}" class="inline-flex min-h-11 items-center hover:underline">Account</a>
                    <a href="{{ route('year-overview') }}" class="inline-flex min-h-11 items-center hover:underline">Yearly Recap</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center hover:underline">Log in</a>
                @endauth

                <a href="#" data-donate
                   class="absolute right-4 top-1 inline-flex min-h-10 items-center md:static bg-primary-blue hover:bg-[#2aaec6] text-primary font-medium uppercase rounded-xl px-4 py-2 md:px-6 transition">
                    Donate now
                </a>
            </div>
        </div>
    </div>
</nav>
