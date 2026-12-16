<dialog id="donation-popup"
        data-donation-success="{{ session()->has('donation_success') ? '1' : '0' }}"
        data-donation-errors="{{ $errors->has('donation-*') ? '1' : '0' }}"
        data-refresh-on-close="{{ request()->routeIs('projects', 'profile.edit', 'profile.receipts', 'year-overview', 'admin.index') ? '1' : '0' }}"
        aria-labelledby="donation-title"
        class="relative m-auto max-h-[90vh] supports-[height:100dvh]:max-h-[calc(100dvh-2rem)] overscroll-contain w-[calc(100%-2rem)] max-w-xl overflow-y-auto rounded-3xl border-0 bg-white p-0 text-water-ink shadow-2xl">
    <form method="dialog" class="absolute right-4 top-4 z-10">
        <button type="submit"
                aria-label="Close donation window"
                class="flex h-10 w-10 items-center justify-center rounded-full bg-water-light text-xl text-water-ink transition hover:bg-water-cyan focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-water-ink">
            &times;
        </button>
    </form>

    <div id="donation-popup-content"></div>

    <template id="donation-donate-template">
        @include('donation.partials.donate')
    </template>

    <template id="donation-payment-template">
        @include('donation.partials.payment')
    </template>

    <template id="donation-thanks-template">
        @if (session('donation_success'))
            @include('donation.partials.thanks', ['confirmation' => session()->only([
                'donation_receipt_id', 'donation_email_failed', 'donation_email_preview',
            ])])
        @endif
    </template>

</dialog>

@vite(['resources/js/donation-popup.js', 'resources/css/donation-popup.css'])
