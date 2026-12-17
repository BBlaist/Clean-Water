<nav class="cw-nav" aria-label="Slide navigation">
    @if ($topProject)
        <button type="button" class="cw-back previous-slide" hidden>← Back</button>
        <button type="button" class="cw-action next-slide">Next →</button>
        <button type="button" class="cw-action" id="share-impact" hidden>
            <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="18" cy="5" r="3" /><circle cx="6" cy="12" r="3" /><circle cx="18" cy="19" r="3" />
                <path d="m8.6 10.5 6.8-4M8.6 13.5l6.8 4" />
            </svg>
            Share your impact
        </button>
    @else
        <form method="dialog" class="ml-auto"><button type="submit" class="cw-action">Done</button></form>
    @endif
</nav>
