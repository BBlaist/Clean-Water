<section aria-labelledby="recap-impact-title"
         class="flex size-96 flex-col items-center justify-between overflow-hidden rounded-xl
                bg-water-navy p-6 text-center text-white">
    <div class="space-y-4">
        <p class="text-sm font-semibold uppercase tracking-[.2em] text-water-cyan">
            Your {{ $recapYear }} impact
        </p>

        @if ($recapBottles > 0)
            <h2 id="recap-impact-title" class="text-3xl font-semibold leading-tight">
                You helped clean {{ number_format((int) $recapBottles) }} bottles!

            </h2>
            <p class="text-base leading-relaxed text-water-light">
                Thank you for donating in {{ $recapYear }}!
            </p>
        @else
            <h2 id="recap-impact-title" class="text-3xl font-semibold leading-tight">
                Every donation counts
            </h2>
            <p class="text-base leading-relaxed text-water-light">
                Donate to see how many bottles you help clean.
            </p>
        @endif
    </div>

    @if ($topProject)
        <button type="button"
                class="next-slide inline-flex min-h-12 items-center justify-center rounded-lg bg-water-cyan
                       px-5 py-2 text-base font-semibold leading-tight text-water-ink hover:bg-[#2aaec6]
                       focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
            Next
        </button>
    @else
        <form method="dialog">
            <button type="submit" class="min-h-12 rounded-lg bg-water-cyan px-5 py-2 font-semibold text-water-ink">
                Done
            </button>
        </form>
    @endif
</section>
