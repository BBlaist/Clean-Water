<section
    class="bg-ocean relative flex size-96 flex-col items-center gap-4 overflow-hidden rounded-3xl bg-cover bg-center px-6 py-7 text-white">
    <h2 class="text-2xl font-bold">Your top project</h2>

    <article class="flex w-full items-center gap-3 rounded-xl bg-slate-950/45 p-3 text-left backdrop-blur-sm">
        <img class="h-24 w-24 shrink-0 rounded-lg object-cover" src="{{ asset('images/cleanup-before.jpg') }}"
            alt="Cleanup project on the Indian coast">
        <div class="space-y-2">
            <h3 class="font-semibold leading-tight">Indian river cleanup</h3>
            <p class="text-xs leading-snug">50% of your donations went to this project.</p>
        </div>
    </article>

    <p class="text-center text-sm">Together, we helped clean a total of 750,000 bottles!</p>

    @include('recap.slide-navigation')
</section>
