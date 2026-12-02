<nav class="bg-[#E3EBFF] font-sans antialiased">
    <div class="flex items-stretch h-14">

        {{-- Logo block --}}
        <a href="{{ route('home') }}" class="shrink-0 flex">
            <x-application-logo class="h-full w-auto object-cover"/>
        </a>

        {{-- Links --}}
        <div class="flex flex-1 items-center justify-between px-8 text-[#053755] font-bold text-lg">

            {{-- Left --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('projects') }}" class="hover:underline">Projects</a>
            </div>

            {{-- Right --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('year-overview') }}" class="hover:underline">Yearly Recap</a>
                <a href="#"
                   class="bg-[#33c1d9] hover:bg-[#2aaec6] text-[#053755] font-medium uppercase rounded-xl px-6 py-2 transition">
                    Donate now
                </a>
            </div>
        </div>
    </div>
</nav>
