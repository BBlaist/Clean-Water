<footer class="bg-[#406f7a] text-white">
    <div class="mx-auto flex max-w-5xl flex-col gap-10 px-6 py-12 md:flex-row md:justify-between">


        <div class="max-w-xs">
            <a href="{{ route('home') }}" class="text-2xl tracking-wide text-header">
                CLEAN|WATER
            </a>
            <p class="mt-3 text-sm leading-snug text-white">
                Helping clean up the world's rivers and oceans, one project at a time.
            </p>
            <a href="#" id="donate"
               class="mt-5 inline-block rounded-xl bg-primary-blue px-6 py-2 font-medium uppercase text-primary transition hover:bg-[#2aaec6]">
                Donate now
            </a>
        </div>


        <nav aria-label="Footer" class="text-sm">
            <h2 class="mb-3 font-bold uppercase tracking-wider text-header">Explore</h2>
            <ul class="space-y-2">
                <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
                <li><a href="{{ route('projects') }}" class="hover:underline">Projects</a></li>
                <li><a href="{{ route('year-overview') }}" class="hover:underline">Yearly Recap</a></li>
            </ul>
        </nav>


        <div class="text-sm">
            <h2 class="mb-3 font-bold uppercase tracking-wider text-header">Contact</h2>
            <ul class="space-y-2">
                <li><a href="mailto:info@clean-water.test" class="hover:underline">info@clean-water.test</a></li>
                <li class="text-white">Rotterdam, The Netherlands</li>
            </ul>
        </div>
    </div>


    <div class="border-t border-white/15">
        <div
            class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-2 px-6 py-4 text-xs text-white/70 sm:flex-row">
            <p>&copy; {{ date('Y') }} Cleanwater. All rights reserved.</p>
            <p></p>
        </div>
    </div>
</footer>


