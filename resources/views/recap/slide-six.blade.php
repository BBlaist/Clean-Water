<section
    class="bg-ocean relative flex size-96 flex-col items-center justify-between overflow-hidden rounded-3xl bg-cover bg-center px-7 py-8 text-center text-white">
    <div class="flex flex-1 flex-col items-center justify-center gap-4">
        <h2 class="text-3xl font-bold leading-tight">Thanks for your help!</h2>
        <div class="flex flex-col justify-center items-center gap-2">
            <p class="text-sm font-semibold uppercase tracking-[.16em] text-cyan-100">Please share your impact</p>
            <button type="button" id="share-impact"
                    class="inline-flex items-center gap-2 rounded-lg bg-orange-300 px-5 py-2 font-semibold text-slate-900 shadow-md transition hover:bg-orange-200">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="18" cy="5" r="3"/>
                    <circle cx="6" cy="12" r="3"/>
                    <circle cx="18" cy="19" r="3"/>
                    <path d="m8.6 10.5 6.8-4M8.6 13.5l6.8 4"/>
                </svg>
                Share your impact
            </button>
            <p class="text-sm">Together, we can reach more people and clean the ocean!</p>
            <p id="share-impact-status" class="min-h-5 text-xs text-cyan-100" role="status" aria-live="polite"></p>
        </div>
    </div>

    <button type="button"
            class="previous-slide rounded-lg bg-primary-blue px-5 py-2 text-sm font-semibold text-primary transition hover:bg-[#2aaec6]">
        ← Back
    </button>
</section>
