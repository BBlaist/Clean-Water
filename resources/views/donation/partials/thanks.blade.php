<section class="grid justify-items-center gap-4 p-8 py-16 text-center sm:p-12">
    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-water-light text-3xl font-bold text-water-ink"
         aria-hidden="true">
        &check;
    </div>
    <p class="text-xs font-bold uppercase tracking-[0.18em] text-water-cyan">Thank you</p>
    <h1 id="donation-title" class="font-poppins text-2xl font-semibold text-water-ink sm:text-3xl">
        Your support makes a difference
    </h1>
    <p class="max-w-sm text-sm leading-relaxed text-water-ink/70">
        Thank you for contributing to cleaner oceans and a healthier planet.
    </p>
    @if (session('donation_email_failed'))
        <p role="status" class="max-w-sm rounded-lg bg-water-light p-3 text-sm text-water-ink">
            Your donation was saved, but we couldn't send the confirmation email. You don't need to donate again.
        </p>
    @elseif (session('donation_email_preview'))
        <p role="status" class="text-sm text-water-ink">
            Your donation was saved. Email delivery is disabled on this site.
        </p>
    @elseif (session('donation_success'))
        <p role="status" class="text-sm text-water-ink">
            We sent a confirmation to the email address you entered.
        </p>
    @endif
    @if (session('donation_receipt_id') && auth()->user()?->receiptDetails?->isComplete())
        <a href="{{ route('profile.receipts.download', session('donation_receipt_id')) }}"
           class="inline-flex min-h-12 items-center rounded-xl bg-water-cyan px-5 py-3 font-semibold text-water-ink
                  hover:bg-water-light focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
            Download receipt (PDF)
        </a>
        <a href="{{ route('year-overview') }}" class="font-semibold text-water-ink underline underline-offset-4">
            Go to Yearly Recap
        </a>
    @elseif (session('donation_success') && auth()->check())
        <a href="{{ route('year-overview') }}"
           class="inline-flex min-h-12 items-center rounded-xl bg-water-cyan px-5 py-3 font-semibold text-water-ink
                  hover:bg-water-light focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
            Go to Yearly Recap
        </a>

        <p class="max-w-sm text-sm leading-relaxed text-water-ink">
            To view and download your receipt, complete all five fields in Profile settings under Receipt details.
        </p>
        <a href="{{ route('profile.settings', ['from' => 'receipts']) }}#receipt-details"
           class="font-semibold text-water-ink underline underline-offset-4">
            Fill in receipt details
        </a>
    @endif
</section>
