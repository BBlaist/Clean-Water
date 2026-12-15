<dialog class="bg-transparent size-fit backdrop:bg-white-blue/60 backdrop:backdrop-blur-sm">
    <div class="flex items-start gap-2">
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


        <button id="close-recap-dialog" class="text-lg text-white">X</button>
    </div>
</dialog>

{{-- de dialog om slides te selecteren om te delen --}}
<dialog id="shareDialog"
        class="m-auto max-h-[85vh] w-[min(42rem,calc(100vw-2rem))] overflow-y-auto rounded-2xl border-0 bg-white p-4 text-[#053755] shadow-2xl sm:p-6">
    <fieldset id="imagesSelect" class="grid grid-cols-2 gap-3 border-0 p-0 sm:grid-cols-3">
        <legend class="col-span-full mb-3 text-lg font-bold">Choose which slides to share:</legend>
    </fieldset>

    <output id="output"></output>

    <div class="mt-4 flex justify-end gap-3">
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
