<section aria-labelledby="recap-before-after-title"
         class="flex size-96 flex-col items-center gap-3 overflow-hidden rounded-xl
                bg-water-navy p-6 text-white">
    <h2 id="recap-before-after-title" class="text-2xl font-semibold leading-tight">
        Before &amp; After
    </h2>
    <p class="text-sm text-water-light">
        See the difference your support makes
    </p>

    <div class="relative h-48 w-full overflow-hidden rounded-xl border border-water-divider">
        <img class="absolute inset-0 block h-full w-full object-cover"
             src="{{ asset('images/cleanup-after.jpg') }}"
             alt="Polluted coast before the cleanup">
        <div class="img-comp-overlay absolute inset-0 overflow-hidden">
            <img class="block h-full w-full object-cover"
                 src="{{ asset('images/cleanup-before.jpg') }}"
                 alt="Cleaned coast after the cleanup">
        </div>
    </div>

    @include('recap.slide-navigation')
</section>
