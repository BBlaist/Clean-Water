<nav class="bg-[#E3EBFF] font-sans antialiased">
    <div class="flex items-stretch h-14">

        {{-- Logo block --}}
        <a href="{{ route('home') }}" class="shrink-0 flex">
            <x-nav-logo class="h-full w-auto object-cover"/>
        </a>

        {{-- Links --}}
        <div class="flex flex-1 items-center justify-between px-8 text-primary font-bold text-lg">

            {{-- Left --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('projects') }}" class="hover:underline">Projects</a>
            </div>

            {{-- Right --}}
            <div class="flex items-center gap-8">
                @auth
                    <a href="{{ route('profile.edit') }}" class="hover:underline">Account</a>
                    <a href="{{ route('year-overview') }}" class="hover:underline">Yearly Recap</a>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Log in</a>
                @endauth

                <a href="#" data-donate
                   class="bg-primary-blue hover:bg-[#2aaec6] text-primary font-medium uppercase rounded-xl px-6 py-2 transition">
                    Donate now
                </a>
            </div>
        </div>
    </div>
</nav>
