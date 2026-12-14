<section aria-labelledby="recap-multiple-projects-title"
         class="flex size-96 flex-col items-center gap-3 overflow-hidden rounded-xl
                bg-water-navy px-5 pb-6 pt-5 text-white">
    <h2 id="recap-multiple-projects-title"
        class="text-center text-xl font-semibold leading-tight">
        You made an impact on multiple projects!
    </h2>

    <div class="flex w-full flex-col gap-2">
        @foreach ($recapProjects as $item)
            <article class="flex items-center gap-3 rounded-xl border border-water-divider bg-white/10 p-1.5">
                <img class="h-12 w-14 shrink-0 rounded-md object-cover"
                     src="{{ asset($item['project']->image_path) }}"
                     alt="">
                <div class="min-w-0 flex-1">
                    <h3 class="truncate text-sm font-semibold text-water-cyan">
                        {{ $item['project']->name }}
                    </h3>
                    <p class="text-sm text-water-light">
                        {{ number_format($item['bottles']) }} bottles cleaned
                    </p>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-auto w-full">
        @include('recap.slide-navigation')
    </div>
</section>
