<nav class="bg-[#E3EBFF] font-sans antialiased">
    <div class="flex items-stretch h-14">

        {{-- Logo block --}}
        <a href="{{ route('home') }}" class="shrink-0 flex">
            <x-nav-logo class="h-full w-auto object-cover"/>
        </a>


        <div class="hidden md:flex flex-1 items-center justify-between px-8 text-primary font-bold text-lg">
            <div class="flex items-center gap-8">
                <a href="{{ route('projects') }}" class="hover:underline">Projects</a>
            </div>

            <div class="flex items-center gap-8">
                <a href="{{ route('year-overview') }}" class="hover:underline">Yearly Recap</a>
                <a href="#" id="donate"
                   class="bg-primary-blue hover:bg-[#2aaec6] text-primary font-medium uppercase rounded-xl px-6 py-2 transition">
                    Donate now
                </a>
            </div>
        </div>


        <button id="nav-toggle" type="button"
                class="md:hidden ml-auto px-4 text-primary"
                aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
            <svg id="icon-open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg id="icon-close" class="h-6 w-6 hidden" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
            </svg>
        </button>
    </div>


    <div id="mobile-menu" class="hidden md:hidden border-t border-primary/10">
        <div class="flex flex-col gap-4 px-8 py-4 text-primary font-bold text-lg">
            <a href="{{ route('projects') }}" class="hover:underline">Projects</a>
            <a href="{{ route('year-overview') }}" class="hover:underline">Yearly Recap</a>
            <a href="#" id="donate"
               class="bg-primary-blue hover:bg-[#2aaec6] text-primary font-medium uppercase rounded-xl px-6 py-2 text-center transition">
                Donate now
            </a>
        </div>
    </div>
</nav>


<script>
    const toggle = document.getElementById('nav-toggle');
    const menu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('icon-open');
    const iconClose = document.getElementById('icon-close');

    toggle.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('hidden') === false;
        iconOpen.classList.toggle('hidden', isOpen);
        iconClose.classList.toggle('hidden', !isOpen);
        toggle.setAttribute('aria-expanded', isOpen);
    });
</script>
