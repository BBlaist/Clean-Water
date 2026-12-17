@php
    $cards = $topProject ? ['one', 'two', 'three', 'four', 'five', 'six'] : ['one'];
@endphp
<dialog id="recap-dialog" class="cw-dialog" aria-label="Yearly recap">
    <div class="cw-frame">
        <div class="cw-header">
            <div class="flex items-center justify-between">
                <span>Yearly recap</span>
                <button type="button" class="cw-close" id="close-recap-dialog" aria-label="Close yearly recap">&times;</button>
            </div>
            @if ($topProject)
                <div class="cw-steps" aria-hidden="true">
                    @foreach ($cards as $card)
                        <span @class(['is-current' => $loop->first])></span>
                    @endforeach
                </div>
            @endif
            <span id="recap-position" class="sr-only" aria-live="polite" aria-atomic="true"></span>
        </div>

        @foreach ($cards as $card)
            <section class="recap-slide cw-{{ $card }}" aria-labelledby="cw-title-{{ $card }}"
                     @if (!$loop->first) hidden @endif>
                @include('recap.slide-'.$card)
            </section>
        @endforeach
        @include('recap.slide-navigation')
    </div>
</dialog>

@if ($topProject)
    <dialog id="shareDialog" class="cw-dialog" aria-labelledby="cw-share-heading">
        <div class="flex items-center justify-between gap-2">
            <h2 id="cw-share-heading">Share your impact</h2>
            <button type="button" class="cw-close" id="closeShareDialog" aria-label="Close sharing">&times;</button>
        </div>
        <div class="cw-share-intro flex flex-wrap items-center justify-between gap-1">
            <p id="cw-share-instructions">Choose which slides to share.</p>
            <output id="cw-count" aria-live="polite"></output>
        </div>
        <fieldset id="imagesSelect" aria-labelledby="cw-share-instructions" class="grid min-w-0 grid-cols-2 gap-3"></fieldset>
        <p id="cw-share-message" role="status"></p>
        <div id="cw-downloads" class="flex flex-wrap gap-3"></div>
        <div class="cw-share-actions flex flex-wrap items-center justify-between gap-1">
            <button type="button" class="cw-back" id="cw-cancel">Cancel</button>
            <button type="button" class="cw-action" id="share-selected-slides">Share selected slides</button>
        </div>
    </dialog>
@endif
