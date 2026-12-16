<dialog id="recap-dialog" aria-label="Yearly recap"
        class="m-auto w-[calc(100%-2rem)] max-w-sm max-h-[90vh] supports-[height:100dvh]:max-h-[calc(100dvh-2rem)] overflow-y-auto overscroll-contain rounded-xl bg-water-navy p-0 text-white backdrop:bg-water-navy/60 backdrop:backdrop-blur-sm">
    <div class="sticky top-0 z-10 flex items-center justify-between border-b border-water-divider bg-water-navy pl-5 pr-2">
        <span class="text-sm font-semibold text-water-light">Yearly recap</span>
        <button type="button" id="close-recap-dialog" aria-label="Close yearly recap"
                class="min-h-11 min-w-11 rounded-lg text-2xl hover:bg-white/10">&times;</button>
    </div>
    <div>
        <div class="recap-slide">
            @include('recap.slide-one')
        </div>
        @if ($topProject)
            <div class="recap-slide hidden">
                @include('recap.slide-two')
            </div>
            <div class="recap-slide hidden">
                @include('recap.slide-three')
            </div>
            <div class="recap-slide hidden">
                @include('recap.slide-four')
            </div>
            <div class="recap-slide hidden">
                @include('recap.slide-five')
            </div>
            <div class="recap-slide hidden">
                @include('recap.slide-six')
            </div>
        @endif
    </div>
</dialog>

{{-- de dialog om slides te selecteren om te delen --}}
<dialog id="shareDialog" aria-label="Share recap slides"
        class="m-auto max-h-[85vh] w-[min(42rem,calc(100vw-2rem))] overflow-y-auto rounded-2xl border-0 bg-white p-4 text-[#053755] shadow-2xl sm:p-6">
    <fieldset id="imagesSelect" class="grid min-w-0 grid-cols-2 gap-3 border-0 p-0 sm:grid-cols-3">
        <legend class="col-span-full mb-3 text-lg font-bold">Choose which slides to share:</legend>
    </fieldset>

    <output id="output"></output>

    <div class="mt-4 flex flex-wrap justify-end gap-3">
        <button type="button" id="share-selected-slides"
                class="rounded-lg bg-[#159db4] px-4 py-2 font-semibold text-white transition hover:bg-[#087c93]">
            Share selected slides
        </button>
        <button type="button" id="closeShareDialog"
                class="rounded-lg border border-[#b3c3cb] bg-white px-4 py-2 font-semibold text-[#053755] transition hover:bg-slate-50">
            Close
        </button>
    </div>
</dialog>
