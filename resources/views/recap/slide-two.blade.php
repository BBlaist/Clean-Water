<section aria-labelledby="recap-top-project-title"
         class="flex size-96 flex-col items-center gap-4 overflow-hidden rounded-xl
                bg-water-navy p-6 text-white">
    <h2 id="recap-top-project-title" class="text-2xl font-semibold leading-tight">
        Your top project
    </h2>

    <article class="flex w-full items-center gap-3 rounded-xl border border-water-divider bg-white/10 p-3 text-left">
        <img class="h-24 w-24 shrink-0 rounded-lg object-cover"
             src="{{ asset($topProject['project']->image_path) }}"
             alt="{{ $topProject['project']->name }}">
        <div class="min-w-0 space-y-2">
            <h3 class="text-base font-semibold leading-tight text-water-cyan">
                {{ $topProject['project']->name }}
            </h3>
            <p class="text-sm leading-snug text-water-light">
                {{ $topProject['percent'] }}% of your donations went to this project.
            </p>
        </div>
    </article>

    <p class="text-center text-base leading-snug text-water-light">
        Together, we helped clean a total of {{ number_format($communityBottles) }} bottles!
    </p>

    <div class="mt-auto w-full">
        @include('recap.slide-navigation')
    </div>
</section>
