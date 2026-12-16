<section class="grid grid-cols-1 gap-4 p-4 pt-16 sm:gap-7 sm:p-8 sm:pt-16">
    <button type="button" id="donation-back-button"
            class="absolute top-4 left-4 min-h-10 items-center gap-2 rounded-lg px-3 text-sm font-semibold text-water-ink/70 transition hover:bg-water-light hover:text-water-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-water-ink"
            aria-label="Go back to donation details">
        Go Back
    </button>
    <div id="donation-flow" class="flex w-full max-w-48 items-center justify-self-center gap-3 text-sm font-semibold sm:absolute sm:left-1/2 sm:top-6 sm:-translate-x-1/2">
        <h2 id="donation-flow-donate">1. Donate</h2>
        <span class="h-px flex-1 bg-water-light" aria-hidden="true"></span>
        <h2 id="donation-flow-payment" class="active">2. Payment</h2>
    </div>

    <header class="grid grid-cols-1 gap-2">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-water-cyan">Almost there</p>
        <h1 id="donation-title" class="font-poppins text-2xl font-semibold leading-tight text-water-ink sm:text-3xl">
            Your payment details
        </h1>
        <p class="text-sm leading-relaxed text-water-ink/70">Add your details and choose how to pay.</p>
    </header>

    <form method="POST" action="{{ route('donation.store') }}" class="grid grid-cols-1 gap-5">
        @csrf
        <input type="hidden" name="donation-frequency" id="donation-frequency">
        <input type="hidden" name="donation-amount" id="donation-amount">
        <input type="hidden" name="donation-project" id="donation-project">

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="grid min-w-0 grid-cols-1 content-start gap-2">
                <label for="donation-name" class="text-sm font-semibold text-water-ink">Name</label>
                <input type="text" id="donation-name" name="donation-name" autocomplete="name" required maxlength="255"
                       placeholder="Your name" class="donation-input"
                        value="{{ auth()->user()->name ?? '' }}">
            </div>
            <div class="grid min-w-0 grid-cols-1 content-start gap-2">
                <label for="donation-email" class="text-sm font-semibold text-water-ink">Email address</label>
                <input type="email" id="donation-email" name="donation-email" autocomplete="email" required maxlength="255"
                       placeholder="you@example.com" class="donation-input"
                       value="{{ auth()->user()->email ?? '' }}">
            </div>
        </div>

        <fieldset class="grid min-w-0 grid-cols-1 gap-3">
            <legend class="text-sm font-semibold text-water-ink">Payment method</legend>
            <div id="donation-method" class="grid grid-cols-2 gap-3">
                <button type="button" id="donation-method0" class="donation-choice">iDEAL</button>
                <button type="button" id="donation-method1" class="donation-choice">Credit card</button>
                <button type="button" id="donation-method2" class="donation-choice">PayPal</button>
                <button type="button" id="donation-method3" class="donation-choice">Other</button>
            </div>
        </fieldset>

        <button type="submit" id="donation-payment-button" disabled class="donation-submit disabled:cursor-not-allowed disabled:opacity-60">
            Complete donation
            <span aria-hidden="true">&rarr;</span>
        </button>
        <p class="-mt-3 text-center text-xs text-water-ink/60">Your details are only used to process your contribution.</p>
    </form>
</section>
