<section
    class="bg-clearwater relative flex size-96 flex-col items-center gap-4 overflow-hidden rounded-3xl bg-cover bg-center px-5 py-6 text-white">
    <h2 class="text-center text-2xl font-bold leading-tight">You made an impact on multiple projects!</h2>

    <div class="flex w-full flex-col gap-2">
        <article class="flex items-center gap-3 rounded-xl bg-slate-950/45 p-2 backdrop-blur-sm">
            <img class="h-12 w-14 shrink-0 rounded-md object-cover" src="{{ asset('images/cleanup-after.jpg') }}"
                alt="">
            <div class="min-w-0 flex-1">
                <h3 class="truncate text-sm font-semibold">Indian river cleanup</h3>
                <p class="text-xs">1500 bottles cleaned</p>
            </div>
        </article>
        <article class="flex items-center gap-3 rounded-xl bg-slate-950/45 p-2 backdrop-blur-sm">
            <img class="h-12 w-14 shrink-0 rounded-md object-cover" src="{{ asset('images/project-india.jpeg') }}"
                alt="">
            <div class="min-w-0 flex-1">
                <h3 class="truncate text-sm font-semibold">Indian ocean cleanup</h3>
                <p class="text-xs">900 bottles cleaned</p>
            </div>
        </article>
        <article class="flex items-center gap-3 rounded-xl bg-slate-950/45 p-2 backdrop-blur-sm">
            <img class="h-12 w-14 shrink-0 rounded-md object-cover" src="{{ asset('images/project-spain.jpg') }}"
                alt="">
            <div class="min-w-0 flex-1">
                <h3 class="truncate text-sm font-semibold">Spanish coast cleanup</h3>
                <p class="text-xs">600 bottles cleaned</p>
            </div>
        </article>
    </div>

    @include('recap.slide-navigation')
</section>
